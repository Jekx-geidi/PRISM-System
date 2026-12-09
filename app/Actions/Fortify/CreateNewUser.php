<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Enums\Role;
use App\Models\Resident;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

/**
 * Public self-registration (PRD R01). Always resident-only; any role input is ignored.
 * Creates a pending resident record for staff residency verification.
 */
class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): User
    {
        $data = Validator::make($input, [
            'given_name' => ['required', 'string', 'max:100'],
            'family_name' => ['required', 'string', 'max:100'],
            'email' => $this->emailRules(),
            'password' => $this->passwordRules(),
            'privacy_acknowledged' => ['accepted'],
        ])->validate();

        return DB::transaction(function () use ($data): User {
            $user = User::query()->create([
                'name' => trim($data['given_name'].' '.$data['family_name']),
                'email' => $data['email'],
                'password' => $data['password'],
            ]);
            $user->grantRole(Role::Resident);

            $resident = new Resident([
                'given_name' => $data['given_name'],
                'family_name' => $data['family_name'],
            ]);
            $resident->user_id = $user->id;
            $resident->save();

            Audit::record('resident.registered', 'resident', $resident->id, to: Resident::PENDING, actorId: $user->id);

            return $user;
        });
    }
}
