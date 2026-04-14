<?php

namespace App\Constants\General;

class PermissionConstants
{
    // Individual Permissions
    const VIEW_USERS = 'view_users';
    const CREATE_USERS = 'create_users';
    const EDIT_USERS = 'edit_users';
    const DELETE_USERS = 'delete_users';
    const SUSPEND_USERS = 'suspend_users';
    const VERIFY_CAREGIVER_DOCS = 'verify_caregiver_documents';
    const VIEW_USER_LOGS = 'view_user_logs';
    const VIEW_MEDICAL_HISTORY = 'view_medical_history';
    const UPLOAD_MEDICAL_RECORDS = 'upload_medical_records';
    const WRITE_CARE_NOTES = 'write_care_notes';
    const ACCESS_EMERGENCY_INFO = 'access_emergency_info';
    const VIEW_CARE_PLANS = 'view_care_plans';
    const CREATE_CARE_REQUESTS = 'create_care_requests';
    const VIEW_CARE_REQUESTS = 'view_care_requests';
    const EDIT_CARE_REQUESTS = 'edit_care_requests';
    const ACCEPT_CARE_REQUESTS = 'accept_care_requests';
    const ASSIGN_CAREGIVERS = 'assign_caregivers';
    const CANCEL_CARE_REQUESTS = 'cancel_care_requests';
    const VIEW_APPOINTMENTS = 'view_appointments';
    const BOOK_APPOINTMENTS = 'book_appointments';
    const RESCHEDULE_APPOINTMENTS = 'reschedule_appointments';
    const START_APPOINTMENTS = 'start_appointments';
    const COMPLETE_APPOINTMENTS = 'complete_appointments';
    const VIEW_WALLET = 'view_wallet';
    const VIEW_TRANSACTIONS = 'view_transactions';
    const PROCESS_REFUNDS = 'process_refunds';
    const REQUEST_WITHDRAWALS = 'request_withdrawals';
    const APPROVE_WITHDRAWALS = 'approve_withdrawals';
    const UPDATE_WALLET_BALANCE = 'update_wallet_balance';
    const MANAGE_SERVICE_PRICING = 'manage_service_pricing';
    const VIEW_REVENUE_REPORTS = 'view_revenue_reports';
    const MANAGE_SETTINGS = 'manage_settings';
    const MANAGE_NOTIFICATIONS = 'manage_notifications';
    const MANAGE_CMS_CONTENT = 'manage_cms_content';
    const VIEW_ADMIN_DASHBOARD = 'view_admin_dashboard';
    const RESOLVE_DISPUTES = 'resolve_disputes';
    const ASSIGN_ROLES = 'assign_roles';
    const ASSIGN_PERMISSIONS = 'assign_permissions';
    const UPDATE_PROFILE = 'update_profile';
    const DELETE_PROFILE = 'delete_profile';

    // Role-Based Permission Groups
    const PATIENT_PERMISSIONS = [
        self::VIEW_MEDICAL_HISTORY,
        self::UPLOAD_MEDICAL_RECORDS,
        self::CREATE_CARE_REQUESTS,
        self::CANCEL_CARE_REQUESTS,
        self::VIEW_APPOINTMENTS,
        self::BOOK_APPOINTMENTS,
        self::VIEW_WALLET,
        self::VIEW_TRANSACTIONS,
    ];

    const DOCTOR_PERMISSIONS = [
        self::VIEW_USERS,
        self::VIEW_MEDICAL_HISTORY,
        self::UPLOAD_MEDICAL_RECORDS,
        self::WRITE_CARE_NOTES,
        self::VIEW_CARE_PLANS,
        self::VIEW_CARE_REQUESTS,
        self::ACCEPT_CARE_REQUESTS,
        self::VIEW_APPOINTMENTS,
        self::START_APPOINTMENTS,
        self::COMPLETE_APPOINTMENTS,
    ];

    const HOSPITAL_ADMIN_PERMISSIONS = [
        self::VIEW_USERS,
        self::CREATE_USERS,
        self::EDIT_USERS,
        self::SUSPEND_USERS,
        self::ASSIGN_CAREGIVERS,
        self::VIEW_APPOINTMENTS,
        self::RESCHEDULE_APPOINTMENTS,
        self::VIEW_TRANSACTIONS,
        self::RESOLVE_DISPUTES,
    ];

    /**
     * Sudo Admin gets everything
     */
    public static function all(): array
    {
        $reflection = new \ReflectionClass(__CLASS__);
        return array_values(array_filter($reflection->getConstants(), function ($value) {
            return is_string($value);
        }));
    }
}