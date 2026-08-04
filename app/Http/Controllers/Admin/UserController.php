<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Support\Permissions;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->orderByDesc('is_super_admin')
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'groups' => Permissions::groups(),
        ]);
    }

    public function store(UserRequest $request)
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'permissions' => Permissions::onlyKnown($data['permissions'] ?? []),
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "تم إنشاء حساب «{$user->name}» بنجاح.");
    }

    public function edit(User $user): View
    {
        $this->guardAgainstEditingSuperAdmin($user);

        return view('admin.users.edit', [
            'user' => $user,
            'groups' => Permissions::groups(),
        ]);
    }

    public function update(UserRequest $request, User $user)
    {
        $this->guardAgainstEditingSuperAdmin($user);

        $data = $request->validated();

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->permissions = Permissions::onlyKnown($data['permissions'] ?? []);

        if (filled($data['password'] ?? null)) {
            $user->password = $data['password'];
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "تم تحديث حساب «{$user->name}» بنجاح.");
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->isSuperAdmin()) {
            return back()->with('error', 'لا يمكن حذف حساب السوبر أدمن.');
        }

        if ($user->is($request->user())) {
            return back()->with('error', 'لا يمكنك حذف حسابك الخاص.');
        }

        $name = $user->name;

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "تم حذف حساب «{$name}» بنجاح.");
    }

    /**
     * حساب السوبر أدمن غير قابل للتعديل من لوحة التحكم —
     * صلاحياته مطلقة بحكم الرتبة ولا معنى لتحريرها.
     */
    private function guardAgainstEditingSuperAdmin(User $user): void
    {
        abort_if($user->isSuperAdmin(), 403, 'لا يمكن تعديل حساب السوبر أدمن من لوحة التحكم.');
    }
}
