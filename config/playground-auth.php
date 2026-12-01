<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Packages
    |--------------------------------------------------------------------------
    |
    | PLAYGROUND_AUTH_PACKAGES may be used to load abilities from other packages.
    |
    | PLAYGROUND_AUTH_REQUIRE_PACKAGE_ABILITIES is enabled by default. When
    |   using token abilities, this value ensures that `playground-auth` is
    |   included in `PLAYGROUND_AUTH_PACKAGES` if omitted in the .env.
    |
    | PLAYGROUND_AUTH_DEBUG Requires config(app.debug) to be true to display logs.
    */

    'packages' => is_string(env('PLAYGROUND_AUTH_PACKAGES', 'playground-auth')) ? array_map(
        'trim',
        explode(',', env('PLAYGROUND_AUTH_PACKAGES', 'playground-auth'))
    ) : [],

    'require' => [
        /**
         * @var bool package_abilities   By default, require
         */
        'package_abilities' => (bool) env('PLAYGROUND_AUTH_REQUIRE_PACKAGE_ABILITIES', true),
    ],

    /**
     * @var bool debug   Enable authentication debugging messages.
     */
    'debug' => (bool) env('PLAYGROUND_AUTH_DEBUG', false),
    // 'debug' => (bool) env('PLAYGROUND_AUTH_DEBUG', true),

    /*
    |--------------------------------------------------------------------------
    | Loading
    |--------------------------------------------------------------------------
    |
    | PLAYGROUND_AUTH_LOAD_COMMANDS enables Console\Commands\HashPassword
    |
    | PLAYGROUND_AUTH_LOAD_TRANSLATIONS loads translations in /lang
    |
    */

    'load' => [
        'commands' => (bool) env('PLAYGROUND_AUTH_LOAD_COMMANDS', true),
        'translations' => (bool) env('PLAYGROUND_AUTH_LOAD_TRANSLATIONS', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Redirects
    |--------------------------------------------------------------------------
    |
    | PLAYGROUND_AUTH_REDIRECT may be disabled to show an error page instead.
    */

    /**
     * @var ?string redirect   Specify for redirect()->guest($redirect)
     */
    'redirect' => env('PLAYGROUND_AUTH_REDIRECT', 'login'),
    // 'redirect' => null,

    /*
    |--------------------------------------------------------------------------
    | Policies
    |--------------------------------------------------------------------------
    |
    | ModelPolicy supports multiple security implementations.
    |
    | Options for Sanctum:
    | - PLAYGROUND_AUTH_USER_PRIVILEGES - allow saving privileges in the user model.
    | - PLAYGROUND_AUTH_VERIFY === sanctum
    |
    | Verification:
    | - admin: $user->isAdmin()
    | - policy: $user->can()
    | - privileges: $user->hasPrivilege()
    | - roles: $user->hasRole()
    | - sanctum: $user->currentAccessToken()->can()
    | - user: ! empty($user)
    */

    /**
     * @var string verify   admin|user|policy|privileges|roles|sanctum
     */
    'verify' => env('PLAYGROUND_AUTH_VERIFY', 'sanctum'),

    /**
     * @var bool sanctum   Enable Sanctum
     */
    'sanctum' => (bool) env('PLAYGROUND_AUTH_SANCTUM', true),

    /**
     * @var bool hasPrivilege   Enable if the user model has $user->hasPrivilege($privilege)
     */
    'hasPrivilege' => (bool) env('PLAYGROUND_AUTH_HAS_PRIVILEGE', false),

    /**
     * @var bool hasPrivilege   Enable if the user model has the attribute User::$privileges
     */
    'userPrivileges' => (bool) env('PLAYGROUND_AUTH_USER_PRIVILEGES', false),

    /**
     * @var bool hasRole   Enable if the user model has $user->hasRole($role)
     */
    'hasRole' => (bool) env('PLAYGROUND_AUTH_HAS_ROLE', false),

    /**
     * @var bool userRole   Enable if the user model has the attribute User::$role
     */
    'userRole' => (bool) env('PLAYGROUND_AUTH_USER_ROLE', false),

    /**
     * @var bool userRoles   Enable if the user model has the attribute User::$roles
     */
    'userRoles' => (bool) env('PLAYGROUND_AUTH_USER_ROLES', false),

    /**
     * @var string canDefault  The default privilege for Auth\Can::class checks.
     *             A value is required for Sanctum checks.
     */
    'canDefault' => env('PLAYGROUND_AUTH_CAN_DEFAULT', 'app'),

    /*
    |--------------------------------------------------------------------------
    | Token configuration
    |--------------------------------------------------------------------------
    |
    | Enabling Sanctum provides token and API key support.
    |
    | TODO We could/shoud add Passport support.
    |
    */

    'token' => [

        /**
         * @var string abilities   merge|user
         */
        'abilities' => env('PLAYGROUND_AUTH_TOKEN_ABILITIES', 'merge'),

        /**
         * @var ?string expires   Set expires to null to allow tokens to live forever.
         */
        'expires' => env('PLAYGROUND_AUTH_TOKEN_EXPIRES', 'tomorrow midnight'),

        /**
         * @var string name   The token name.
         */
        'name' => env('PLAYGROUND_AUTH_TOKEN_NAME', 'app'),

        /**
         * @var bool listed   Use the listed admins and managers in this configuration.
         */
        'listed' => (bool) env('PLAYGROUND_AUTH_TOKEN_LISTED', false),

        /**
         * @var bool roles   Check the user role(s) for applying abilities.
         */
        'roles' => (bool) env('PLAYGROUND_AUTH_TOKEN_ROLES', false),

        /**
         * @var bool privileges  Allow the attribute User::$privileges to be used for authorization.
         */
        'privileges' => (bool) env('PLAYGROUND_AUTH_TOKEN_PRIVILEGES', false),

        /**
         * @var bool sanctum   The token will use Sanctum.
         */
        'sanctum' => (bool) env('PLAYGROUND_AUTH_TOKEN_SANCTUM', true),

        /**
         * @var bool session   Save the token in the session.
         */
        'session' => (bool) env('PLAYGROUND_AUTH_TOKEN_SESSION', false),

        /**
         * @var string session_name   The session name for the token.
         */
        'session_name' => env('PLAYGROUND_AUTH_TOKEN_SESSION_NAME', 'sanctum'),

        /**
         * @var bool transient   Allow transient tokens in policies.
         */
        'transient' => (bool) env('PLAYGROUND_AUTH_TOKEN_TRANSIENT', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Listed admins and managers
    |--------------------------------------------------------------------------
    |
    | Allow specifying a set of admins and/or managers.
    |
    */

    /**
     * @var array<int, string> admins Provide an array of email addresses for admin privileges.
     */
    'admins' => [
        // 'cindy@example.com',
        // 'joe@example.com',
        // 'tim@example.com',
    ],

    /**
     * @var array<int, string> managers Provide an array of email addresses for manager privileges.
     */
    'managers' => [
        // 'sally@example.com',
    ],

    /*
    |--------------------------------------------------------------------------
    | Abilities
    |--------------------------------------------------------------------------
    |
    | Root: has all privileges, where applicable. Root users should not use UIs.
    |
    | Admins: have wildcard access, at top level of resources.
    |
    | Manager: Has wildcard access at the model level.
    |
    | User: Has specific privileges and no wildcards.
    |
    | Guest: Specify `deny` for no privileges.
    |
    */

    'abilities' => [
        'forbidden' => [
            // '*',
            // 'root',
        ],
        'settablePlayground' => true,
        'settablePrivileges' => true,
        'settableRoles' => true,
        'admin' => [
            'app:*',
            'playground:*',
            'playground-auth:*',
        ],
        'manager' => [
            'app:view',

            'playground:view',

            'playground-auth:logout',
            'playground-auth:reset-password',
        ],
        'user' => [
            'app:view',

            'playground:view',

            'playground-auth:logout',
            'playground-auth:reset-password',
        ],
        'guest' => [
            'deny',
        ],
        // 'guest' => [
        //     'app:view',

        //     'playground:view',

        //     'playground-auth:logout',
        //     'playground-auth:reset-password',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Permissions
    |--------------------------------------------------------------------------
    |
    |
    | @see \Playground\Auth\Acl::DEFAULT_PERMISSIONS
    */

    'permissions' => [
        // Default permissions:
        // 'api',
        // 'app',
        // 'create',
        // 'edit',
        // 'destroy',
        // 'lock',
        // 'index',
        // 'restore',
        // 'show',
        // 'store',
        // 'unlock',
        // 'update',
        // 'view',
        // 'viewAny',
    ],

    /*
    |--------------------------------------------------------------------------
    | Roles
    |--------------------------------------------------------------------------
    |
    |
    */

    'roles' => [
        // Admins may be promoted to wheel.
        [
            'id' => 'admin',
            'label' => 'Admin',
            'group' => 'admin',
        ],
        [
            'id' => 'client',
            'label' => 'Client',
            'group' => 'user',
        ],
        [
            'id' => 'client-admin',
            'label' => 'Client Admin',
            'group' => 'admin',
        ],
        [
            'id' => 'guest',
            'label' => 'Guest',
            'group' => 'user',
        ],
        [
            'id' => 'manager',
            'label' => 'Manager',
            'group' => 'admin',
        ],
        [
            'id' => 'manager-admin',
            'label' => 'Manager Admin',
            'group' => 'admin',
        ],
        [
            'id' => 'nobody',
            'label' => 'Nobody',
            'group' => 'user',
        ],
        [
            'id' => 'partner',
            'label' => 'Partner',
            'group' => 'user',
        ],
        [
            'id' => 'partner-admin',
            'label' => 'Partner Admin',
            'group' => 'admin',
        ],
        [
            'id' => 'publisher',
            'label' => 'Publisher',
            'group' => 'admin',
        ],
        [
            'id' => 'publisher-admin',
            'label' => 'Publisher Admin',
            'group' => 'admin',
        ],
        [
            'id' => 'sales',
            'label' => 'Sales',
            'group' => 'admin',
        ],
        [
            'id' => 'sales-admin',
            'label' => 'Sales Admin',
            'group' => 'admin',
        ],
        [
            'id' => 'support',
            'label' => 'Support',
            'group' => 'user',
        ],
        [
            'id' => 'support-admin',
            'label' => 'Support Admin',
            'group' => 'admin',
        ],
        [
            'id' => 'user',
            'label' => 'User',
            'group' => 'user',
        ],
        [
            'id' => 'user-admin',
            'label' => 'User Admin',
            'group' => 'admin',
        ],
        [
            'id' => 'vendor',
            'label' => 'Vendor',
            'group' => 'user',
        ],
        [
            'id' => 'vendor-admin',
            'label' => 'Vendor Admin',
            'group' => 'admin',
        ],
    ],
];
