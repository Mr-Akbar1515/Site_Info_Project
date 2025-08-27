<?php

return [

    'models' => [

        /*
         * When using the "HasPermissions" trait from this package, we need to know which
         * Eloquent model should be used to retrieve your permissions. Of course, it
         * is often just the "Permission" model but you may use whatever you like.
         *
         * The model you want to use as a Permission model needs to implement the
         * `Spatie\Permission\Contracts\Permission` contract.
         */

        'permission' => Spatie\Permission\Models\Permission::class,

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * Eloquent model should be used to retrieve your roles. Of course, it
         * is often just the "Role" model but you may use whatever you like.
         *
         * The model you want to use as a Role model needs to implement the
         * `Spatie\Permission\Contracts\Role` contract.
         */

        'role' => Spatie\Permission\Models\Role::class,

    ],

    'table_names' => [

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * table should be used to retrieve your roles. We have chosen a basic
         * default value but you may easily change it to any table you like.
         */

        'roles' => 'roles',

        /*
         * When using the "HasPermissions" trait from this package, we need to know which
         * table should be used to retrieve your permissions. We have chosen a basic
         * default value but you may easily change it to any table you like.
         */

        'permissions' => 'permissions',

        /*
         * When using the "HasPermissions" trait from this package, we need to know which
         * table should be used to retrieve your models permissions. We have chosen a
         * basic default value but you may easily change it to any table you like.
         */

        'model_has_permissions' => 'model_has_permissions',

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * table should be used to retrieve your models roles. We have chosen a
         * basic default value but you may easily change it to any table you like.
         */

        'model_has_roles' => 'model_has_roles',

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * table should be used to retrieve your roles permissions. We have chosen a
         * basic default value but you may easily change it to any table you like.
         */

        'role_has_permissions' => 'role_has_permissions',
    ],

    'column_names' => [
        /*
         * Change this if you want to name the related model primary key other than
         * `model_id`.
         *
         * For example, if you've changed the primary key name of your User model
         * to `id`, you can set this to `user_id`.
         */

        'model_morph_key' => 'model_id',
    ],

    /*
     * When set to true, the method for checking permissions will be case-insensitive.
     */
    'display_permission_in_exception' => false,

    /*
     * When set to true, the package will register routes for artisan commands.
     */
    'register_permission_check_method' => true,

    /*
     * When set to true, the package will register the blade directives.
     */
    'register_blade_directives' => true,

    /*
     * By default wildcard permission lookups are disabled.
     */
    'enable_wildcard_permission' => false,

    /*
     * The cache expiration time in minutes.
     */
    'cache_expiration_time' => 60 * 24,

    /*
     * The cache key to use.
     */
    'cache_key' => 'spatie.permission.cache',

    /*
     * You may optionally indicate a specific cache driver to use for permission and
     * role caching using any of the `store` drivers listed in the cache.php
     * config file.
     *
     * You may also specify a cache prefix that will be used for all permissions
     * and roles cached by this package.
     */
    'cache' => [
        'store' => 'default',
        'prefix' => 'spatie_permission',
    ],

    'log_registration_exception' => true,
];
