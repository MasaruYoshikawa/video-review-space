<?php

namespace App\Services;

use App\Models\GroupInvitation;
use App\Models\GroupUser;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class GroupInvitationService
{
    /**
     * Attach any pending email invitations matching the user's email address.
     *
     * When a matching invite token from the invitation email is present, the user
     * joins immediately (tentative = false). Otherwise, the invitation is converted
     * into a standard Dashboard invitation (tentative = true) for explicit acceptance.
     */
    public function attachPendingInvitationsForUser(User $user, ?string $inviteToken = null): int
    {
        $normalizedEmail = strtolower(trim($user->email));
        if ($normalizedEmail === '') {
            return 0;
        }

        $invitations = GroupInvitation::query()
            ->where('email', $normalizedEmail)
            ->whereNull('accepted_at')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->get();

        if ($invitations->isEmpty()) {
            return 0;
        }

        $attachedCount = 0;

        DB::transaction(function () use ($invitations, $user, $inviteToken, &$attachedCount) {
            foreach ($invitations as $invitation) {
                $tokenMatches = is_string($inviteToken)
                    && $inviteToken !== ''
                    && hash_equals($invitation->token, $inviteToken);

                $existing = GroupUser::query()
                    ->where('group_id', $invitation->group_id)
                    ->where('user_id', $user->id)
                    ->first();

                if (! $existing) {
                    GroupUser::create([
                        'group_id' => $invitation->group_id,
                        'user_id' => $user->id,
                        'tentative' => ! $tokenMatches,
                    ]);
                    $attachedCount++;
                } elseif ($tokenMatches && $existing->tentative) {
                    $existing->update(['tentative' => false]);
                    $attachedCount++;
                }

                $invitation->update(['accepted_at' => now()]);
            }
        });

        return $attachedCount;
    }
}
