<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Define all permissions
        $permissions = [
            // User Management
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',

            // Role Management
            'view_roles',
            'create_roles',
            'edit_roles',
            'delete_roles',

            // Order Management
            'view_orders',
            'create_orders',
            'edit_orders',
            'delete_orders',

            // Project Management
            'view_projects',
            'create_projects',
            'edit_projects',
            'delete_projects',

            // Client Management
            'view_clients',
            'create_clients',
            'edit_clients',
            'delete_clients',

            // Lead Management
            'view_leads',
            'create_leads',
            'edit_leads',
            'delete_leads',
            'view_leads_management',

            // Dashboard
            'view_dashboard',
            'view_dashboard_welcome',
            'view_calendar',
            'view_renewals',

            // Vendor Management
            'view_vendors',
            'create_vendors',
            'edit_vendors',
            'delete_vendors',

            // Service Management
            'view_services',
            'create_services',
            'edit_services',
            'delete_services',

            // Staff Management
            'view_staff',
            'create_staff',
            'edit_staff',
            'delete_staff',

            // Salary Management
            'view_salary_management',
            'upload_salary_management',

            // Task Management
            'view_tasks',
            'create_tasks',
            'edit_tasks',
            'delete_tasks',

            // Book Call
            'view_book_calls',
            'create_book_calls',
            'edit_book_calls',
            'delete_book_calls',

            // Digital Marketing Leads
            'view_digital_marketing_leads',
            'create_digital_marketing_leads',
            'edit_digital_marketing_leads',
            'delete_digital_marketing_leads',

            // Settings Management
            'view_general_settings',
            'view_company_information',
            'view_email_settings',
            'manage_meta_credentials',

            // Social Media Post Management
            'view_social_media_posts',
            'create_social_media_posts',
            'edit_social_media_posts',
            'delete_social_media_posts',
            'manage_social_content_plans',
            'manage_social_festival_events',
            'assign_social_media_posts',
            'review_social_media_posts',
            'send_social_posts_to_client',
            'manage_social_publishing',
            'view_social_media_reports',
            'approve_own_social_posts',
            'comment_own_social_posts',
        ];

        // Create permissions if they don't exist
        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName], ['name' => $permissionName]);
        }

        // Define roles with their permissions
        $roles = [
            'super_admin' => [
                'view_users',
                'create_users',
                'edit_users',
                'delete_users',
                'view_roles',
                'create_roles',
                'edit_roles',
                'delete_roles',
                'view_projects',
                'create_projects',
                'edit_projects',
                'delete_projects',
                'view_clients',
                'create_clients',
                'edit_clients',
                'delete_clients',
                'view_leads',
                'create_leads',
                'edit_leads',
                'delete_leads',
                'view_leads_management',
                'view_dashboard',
                'view_dashboard_welcome',
                'view_calendar',
                'view_renewals',
                'view_vendors',
                'create_vendors',
                'edit_vendors',
                'delete_vendors',
                'view_services',
                'create_services',
                'edit_services',
                'delete_services',
                'view_staff',
                'create_staff',
                'edit_staff',
                'delete_staff',
                'view_salary_management',
                'upload_salary_management',
                'view_tasks',
                'create_tasks',
                'edit_tasks',
                'delete_tasks',
                'view_book_calls',
                'create_book_calls',
                'edit_book_calls',
                'delete_book_calls',
                'view_digital_marketing_leads',
                'create_digital_marketing_leads',
                'edit_digital_marketing_leads',
                'delete_digital_marketing_leads',
                'view_general_settings',
                'view_company_information',
                'view_email_settings',
                'manage_meta_credentials',
                'view_leads_management',
            ],
            'admin' => [
                'view_users',
                'create_users',
                'edit_users',
                'view_roles',
                'create_roles',
                'edit_roles',
                'view_projects',
                'create_projects',
                'edit_projects',
                'view_clients',
                'create_clients',
                'edit_clients',
                'view_leads',
                'create_leads',
                'edit_leads',
                'view_dashboard',
                'view_dashboard_welcome',
                'view_calendar',
                'view_renewals',
                'view_vendors',
                'create_vendors',
                'edit_vendors',
                'view_services',
                'create_services',
                'edit_services',
                'view_staff',
                'create_staff',
                'edit_staff',
                'view_salary_management',
                'upload_salary_management',
                'view_tasks',
                'create_tasks',
                'edit_tasks',
                'view_book_calls',
                'create_book_calls',
                'edit_book_calls',
                'delete_book_calls',
                'view_digital_marketing_leads',
                'create_digital_marketing_leads',
                'edit_digital_marketing_leads',
                'delete_digital_marketing_leads',
                'view_general_settings',
                'view_company_information',
                'view_email_settings',
                'manage_meta_credentials',
                'view_leads_management',
            ],
            'manager' => [
                'view_projects',
                'create_projects',
                'edit_projects',
                'view_clients',
                'create_clients',
                'edit_clients',
                'view_leads',
                'create_leads',
                'edit_leads',
                'view_dashboard',
                'view_dashboard_welcome',
                'view_calendar',
                'view_renewals',
                'view_vendors',
                'view_services',
                'view_staff',
                'view_salary_management',
                'view_tasks',
                'create_tasks',
                'edit_tasks',
                'view_book_calls',
                'create_book_calls',
                'edit_book_calls',
                'delete_book_calls',
                'view_digital_marketing_leads',
                'create_digital_marketing_leads',
                'edit_digital_marketing_leads',
                'delete_digital_marketing_leads',
                'view_general_settings',
                'view_company_information',
                'view_email_settings',
            ],
            'customer' => [
                'view_dashboard',
                'view_dashboard_welcome',
                'view_renewals',
                'view_projects',
                'view_client',
                'view_leads',
                'view_leads_management',
                'manage_meta_credentials',
            ],
            'staff' => [
                'view_projects',
                'view_clients',
                'view_leads',
                'view_dashboard',
                'view_salary_management',
                'view_tasks',
                'create_tasks',
                'edit_tasks',
                'view_book_calls',
                'create_book_calls',
                'edit_book_calls',
                'delete_book_calls',
                'view_digital_marketing_leads',
                'create_digital_marketing_leads',
                'edit_digital_marketing_leads',
                'delete_digital_marketing_leads',
            ],
        ];

        $socialManagerPermissions = [
            'view_social_media_posts', 'create_social_media_posts', 'edit_social_media_posts',
            'delete_social_media_posts', 'manage_social_content_plans', 'manage_social_festival_events',
            'assign_social_media_posts', 'review_social_media_posts', 'send_social_posts_to_client',
            'manage_social_publishing', 'view_social_media_reports',
            'approve_own_social_posts', 'comment_own_social_posts',
        ];
        foreach (['super_admin', 'admin', 'manager'] as $roleName) {
            $roles[$roleName] = array_merge($roles[$roleName], $socialManagerPermissions);
        }
        $roles['staff'] = array_merge($roles['staff'], ['view_social_media_posts', 'edit_social_media_posts']);
        $roles['customer'] = array_merge($roles['customer'], ['view_social_media_posts', 'approve_own_social_posts', 'comment_own_social_posts']);

        // Create roles and assign permissions
        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName], ['name' => $roleName]);

            // Sync permissions (update operation - removes old permissions not in this list)
            $permissionIds = Permission::whereIn('name', $rolePermissions)->pluck('id')->toArray();
            $role->syncPermissions($permissionIds);
        }
    }
}
