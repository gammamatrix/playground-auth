<?php

declare(strict_types=1);
/**
 * Playground
 */

namespace Playground\Auth;

/**
 * \Playground\Auth\Acl
 *
 * NOTE: This is not a class for validation users.
 * - It lists the abilities, roles, permissions and privileges for use by other packages.
 * - There should be no PII in the loaded data, pulled from package configuration files.
 */
class Acl
{
    /**
     * @var string[]
     */
    protected const array DEFAULT_FORBIDDEN = [
        '*',
        'root',
    ];

    /**
     * @var string[]
     */
    protected const array DEFAULT_PERMISSIONS = [
        'api',
        'app',
        'create',
        'edit',
        'destroy',
        'lock',
        'index',
        'restore',
        'show',
        'store',
        'unlock',
        'update',
        'view',
        'viewAny',
    ];

    /**
     * @var array{
     *      abilities: array<string, array<string, string[]>>,
     *      forbidden: string[],
     *      packages: string[],
     *      permissions: string[],
     *      privileges: string[],
     *      roles: array<int, array{
     *          id: string,
     *          label?: string,
     *          group?: string,
     *      }>
     *  }
     */
    protected array $acl = [
        'abilities' => [],
        'forbidden' => [],
        'packages' => [],
        'permissions' => [],
        'privileges' => [],
        'roles' => [],
        'settablePlayground' => true,
        'settablePrivileges' => true,
        'settableRoles' => true,
    ];

    /**
     * @var string[]
     */
    protected array $roleGroups = [
        'admin',
        'manager',
        'user',
        'guest',
    ];

    protected function config(): void
    {
        $config = config('playground-auth');

        if (empty($config) || ! is_array($config)) {
            $config = [];
        }

        $this->configForbidden(
            array_key_exists('forbidden', $config) && is_array($config['forbidden']) ? $config['forbidden'] : [],
        );

        if (! empty($config['packages']) && is_array($config['packages'])
        ) {
            $this->configPackages($config['packages']);
        }

        if (! empty($config['roles']) && is_array($config['roles'])
        ) {
            $this->configRoles($config['roles']);
        }

        $this->configPermissions(
            array_key_exists('permissions', $config) && is_array($config['permissions']) ? $config['permissions'] : [],
        );

        if (! empty($config['privileges']) && is_array($config['privileges'])) {
            $this->configPrivileges($config['privileges']);
        }

        if (! empty($config['abilities'])
            && is_array($config['abilities'])
        ) {
            $this->acl['settablePlayground'] = ! empty($config['abilities']['settablePlayground']);
            $this->acl['settablePrivileges'] = ! empty($config['abilities']['settablePrivileges']);
            $this->acl['settableRoles'] = ! empty($config['abilities']['settableRoles']);
        }
    }

    /**
     * @param  array<mixed>  $packages
     */
    protected function configPackages(array $packages): void
    {
        foreach ($packages as $package) {
            if (! empty($package) && is_string($package) && ! in_array($package, $this->acl['packages'])) {
                $this->acl['packages'][] = $package;
            }
        }
    }

    /**
     * @param  array<mixed>  $forbidden
     */
    protected function configForbidden(array $forbidden): void
    {
        $this->acl['forbidden'] = self::DEFAULT_FORBIDDEN;

        foreach ($forbidden as $value) {
            if (! empty($value) && is_string($value) && ! in_array($value, $this->acl['forbidden'])) {
                $this->acl['forbidden'][] = $value;
            }
        }
    }

    /**
     * @param  array<mixed>  $permissions
     */
    protected function configPermissions(array $permissions): void
    {
        $this->acl['permissions'] = self::DEFAULT_PERMISSIONS;
        foreach ($permissions as $permission) {
            if (! empty($permission) && is_string($permission) && ! in_array($permission, $this->acl['permissions'])) {
                $this->acl['permissions'][] = $permission;
            }
        }
    }

    /**
     * @param  array<mixed>  $privileges
     */
    protected function configPrivileges(array $privileges): void
    {
        foreach ($privileges as $privilege) {
            if (! empty($privilege) && is_string($privilege) && ! in_array($privilege, $this->acl['privileges'])) {
                $this->acl['privileges'][] = $privilege;
            }
        }
    }

    /**
     * @param  array<mixed>  $roles
     */
    protected function configRoles(array $roles): void
    {
        $r = [];

        foreach ($roles as $role) {
            if (! empty($role)
                && is_array($role)
                && ! empty($role['id'])
                && is_string($role['id'])
                && ! in_array($role['id'], $r)) {
                $r[] = $role['id'];
                $this->acl['roles'][] = [
                    'id' => $role['id'],
                    'label' => array_key_exists('label', $role) && is_string($role['label']) ? $role['label'] : $role['id'],
                    'group' => array_key_exists('group', $role) && is_string($role['group']) ? $role['group'] : '',
                ];
            }
        }
    }

    /**
     * @return array{
     *      abilities: array<string, array<string, string[]>>,
     *      forbidden: string[],
     *      packages: string[],
     *      permissions: string[],
     *      privileges: string[],
     *      roles: array<int, array{
     *           id: string,
     *           label?: string,
     *           group?: string,
     *       }>,
     *  }
     */
    public function get(): array
    {
        $this->config();
        $this->abilities();

        return $this->acl;
    }

    protected function abilities(): void
    {
        $this->acl['abilities'] = [];

        foreach ($this->acl['packages'] as $package) {
            $this->acl['abilities'][$package] = [];
            $config = config($package, []) ?? [];
            if (is_array($config) && ! empty($config['abilities']) && is_array($config['abilities'])) {

                foreach ($this->roleGroups as $roleGroup) {
                    if (! empty($config['abilities'][$roleGroup]) && is_array($config['abilities'][$roleGroup])) {
                        $this->acl['abilities'][$package][$roleGroup] = [];
                        foreach ($config['abilities'][$roleGroup] as $ability) {
                            if (! empty($ability)
                                && is_string($ability)
                                && ! in_array($ability, $this->acl['forbidden'])
                                && ! in_array($ability, $this->acl['abilities'][$package][$roleGroup])
                            ) {
                                $this->acl['abilities'][$package][$roleGroup][] = $ability;
                                if (! in_array($ability, $this->acl['privileges'])) {
                                    $this->acl['privileges'][] = $ability;
                                }
                            }
                        }
                    }
                }
            }
        }
    }
}
