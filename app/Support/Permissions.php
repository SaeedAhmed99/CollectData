<?php

namespace App\Support;

/**
 * فهرس صلاحيات لوحة التحكم.
 *
 * هذا هو المصدر الوحيد للحقيقة: أي صلاحية تُضاف هنا تظهر تلقائياً
 * في صفحة إنشاء/تعديل المستخدم، ويُسجَّل لها Gate عند إقلاع التطبيق.
 */
final class Permissions
{
    // ---------- سجلات البيانات ----------
    public const SUBMISSIONS_VIEW = 'submissions.view';
    public const SUBMISSIONS_EDIT = 'submissions.edit';
    public const SUBMISSIONS_DELETE = 'submissions.delete';
    public const SUBMISSIONS_PRINT = 'submissions.print';

    // ---------- إدارة المستخدمين ----------
    public const USERS_VIEW = 'users.view';
    public const USERS_CREATE = 'users.create';
    public const USERS_EDIT = 'users.edit';
    public const USERS_DELETE = 'users.delete';

    /**
     * الصلاحيات مُجمَّعة للعرض في الواجهة.
     *
     * @return array<string, array{label: string, icon: string, abilities: array<string, array{label: string, description: string}>}>
     */
    public static function groups(): array
    {
        return [
            'submissions' => [
                'label' => 'سجلات البيانات',
                'icon' => 'table',
                'abilities' => [
                    self::SUBMISSIONS_VIEW => [
                        'label' => 'عرض السجلات',
                        'description' => 'الدخول إلى جدول السجلات وفتح تفاصيل أي سجل.',
                    ],
                    self::SUBMISSIONS_EDIT => [
                        'label' => 'تعديل السجلات',
                        'description' => 'تعديل بيانات السجلات والأولاد والدورات.',
                    ],
                    self::SUBMISSIONS_DELETE => [
                        'label' => 'حذف السجلات',
                        'description' => 'حذف السجلات نهائياً مع بياناتها المرتبطة.',
                    ],
                    self::SUBMISSIONS_PRINT => [
                        'label' => 'طباعة السجلات',
                        'description' => 'فتح صفحة الطباعة الرسمية وطباعتها.',
                    ],
                ],
            ],

            'users' => [
                'label' => 'إدارة المستخدمين',
                'icon' => 'users',
                'abilities' => [
                    self::USERS_VIEW => [
                        'label' => 'عرض المستخدمين',
                        'description' => 'استعراض قائمة حسابات لوحة التحكم وصلاحياتها.',
                    ],
                    self::USERS_CREATE => [
                        'label' => 'إنشاء حسابات',
                        'description' => 'إضافة حسابات جديدة وتحديد صلاحياتها.',
                    ],
                    self::USERS_EDIT => [
                        'label' => 'تعديل الحسابات',
                        'description' => 'تعديل بيانات الحسابات وصلاحياتها وكلمات مرورها.',
                    ],
                    self::USERS_DELETE => [
                        'label' => 'حذف الحسابات',
                        'description' => 'حذف حسابات لوحة التحكم.',
                    ],
                ],
            ],
        ];
    }

    /**
     * كل مفاتيح الصلاحيات.
     *
     * @return array<int, string>
     */
    public static function all(): array
    {
        $keys = [];

        foreach (self::groups() as $group) {
            foreach (array_keys($group['abilities']) as $ability) {
                $keys[] = $ability;
            }
        }

        return $keys;
    }

    /**
     * التسمية العربية لصلاحية واحدة.
     */
    public static function label(string $ability): string
    {
        foreach (self::groups() as $group) {
            if (isset($group['abilities'][$ability])) {
                return $group['abilities'][$ability]['label'];
            }
        }

        return $ability;
    }

    /**
     * إبقاء المفاتيح المعروفة فقط — يحمي من إدخال قيم عشوائية.
     *
     * @param  array<int, mixed>  $abilities
     * @return array<int, string>
     */
    public static function onlyKnown(array $abilities): array
    {
        return array_values(array_intersect(self::all(), array_map('strval', $abilities)));
    }
}
