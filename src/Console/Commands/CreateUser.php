<?php

/**
 * Playground
 */

declare(strict_types=1);

namespace Playground\Auth\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Playground\Auth\Acl;
use Playground\Models\User;

use function Laravel\Prompts\multiselect;
use function Laravel\Prompts\password;
use function Laravel\Prompts\select;
use function Laravel\Prompts\text;

/**
 * \Playground\Auth\Console\Commands\CreateUser
 */
class CreateUser extends Command
{
    /**
     * @var string The console command name.
     */
    protected $signature = 'auth:create-user
        {--type : The user type: playground|passport|sanctum or auth.providers.users.model}
        {--pretty : Format the JSON output}
        {--json : Output the result as JSON}';

    /**
     * @var string The console command description.
     */
    protected $description = 'Create a new user.';

    /**
     * @var bool Return a JSON response.
     */
    protected $json = false;

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->json = ! empty($this->option('json'));

        $type = null;
        $acl = (new Acl)->get();
        $roleOptions = [];
        foreach ($acl['roles'] as $role) {
            $roleOptions[$role['id']] = $role['id'] ?? $role['label'];
        }

        $name = text(
            label: 'Please provide the name of the user',
            required: true,
        );

        if (empty($name) || ! preg_match('/\A[\p{L}\p{M}\p{N} ]+\z/u', $name)) {
            $this->outputComponents()->error(sprintf('The user name must be filled and contain valid characters: [%1$s]', $name));

            return self::FAILURE;
        }

        $email = text(
            label: 'Please provide a valid email address for the user:',
            required: true,
            validate: ['email' => 'required|email|unique:users']
        );

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->outputComponents()->error(sprintf('The user email must be filled and valid: [%1$s]', $email ?: 'EMPTY'));

            return self::FAILURE;
        }

        $role = select(
            label: 'Please provide a valid role for the user:',
            options: $roleOptions,
            required: true
        );

        unset($roleOptions[$role]);

        $roles = multiselect(
            label: 'Please provide a valid role for the user:',
            options: $roleOptions,
            required: false
        );

        $password = password(
            label: 'Please provide the password:',
            required: true,
        );

        $uc = $this->getUserModelClass($type);
        if (empty($uc)) {
            return self::FAILURE;
        }

        $payload = [
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'roles' => $roles,
            'assets' => [],
        ];
        if (! empty($password)) {
            $payload['password'] = Hash::make($password);
        }

        $user = $uc::create($payload);

        if (! $this->json && $user) {
            $id = $user->getAttribute('id');
            $this->comment(sprintf('User created with id: [%s]', is_scalar($id) ? $id : 'UNREADABLE'));
        }

        if ($this->json) {
            $output = json_encode(
                ['user' => $user->toArray()],
                $this->option('pretty') ? JSON_PRETTY_PRINT : 0
            );
            if ($output) {
                $this->line($output);
            }
        } else {
            $this->line(PHP_EOL);
        }

        return self::SUCCESS;
    }

    /**
     * @return ?class-string<Model>
     */
    protected function getUserModelClass(?string $type = null): ?string
    {
        if ($type === 'playground') {
            $authUserModelClass = User::class;
        } elseif ($type === 'passport') {
            $authUserModelClass = User\PassportUser::class;
        } elseif ($type === 'sanctum') {
            $authUserModelClass = User\SanctumUser::class;
        } else {
            $authUserModelClass = config('auth.providers.users.model');
            if (empty($authUserModelClass) || ! is_string($authUserModelClass) || ! class_exists($authUserModelClass)
                || ! is_subclass_of($authUserModelClass, Authenticatable::class)
                || ! is_subclass_of($authUserModelClass, Model::class)
            ) {
                $this->outputComponents()->error(sprintf(
                    'The user class must exist and implement the Authenticatable interface and extend Model: [%1$s]',
                    is_string($authUserModelClass) ? $authUserModelClass : 'UNREADABLE'
                ));

                return null;
            }
        }

        return $authUserModelClass;

    }
}
