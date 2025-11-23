<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class EmailVerification extends Mailable
{
    use Queueable, SerializesModels;

    public $userId;
    public $username;
    public $firstName;
    public $lastName;
    public $verificationUrl;

    /**
     * Flexible constructor to accept multiple call patterns used across scripts/controllers:
     * - new EmailVerification(User $user)
     * - new EmailVerification($userId, $username, $firstName, $lastName, $verificationUrl)
     * - new EmailVerification($userId, $firstName, $lastName, $verificationUrl) (username will be looked up)
     * - new EmailVerification($firstName, $lastName, $verificationUrl)
     */
    public function __construct($a = null, $b = null, $c = null, $d = null, $e = null)
    {
        $this->userId = null;
        $this->username = '';
        $this->firstName = '';
        $this->lastName = '';
        $this->verificationUrl = '';

        // Case: User model passed
        if ($a instanceof User) {
            $user = $a;
            $this->userId = $user->id ?? null;
            $this->username = $user->username ?? '';
            $this->firstName = $user->first_name ?? '';
            $this->lastName = $user->last_name ?? '';
            $this->verificationUrl = $b ?? route('verification.verify', ['id' => $user->id, 'hash' => sha1($user->active_code ?? '')]);
            return;
        }

        // If first argument looks like an integer -> treat as userId-based constructor
        if (is_int($a) || (is_string($a) && ctype_digit($a))) {
            $this->userId = (int)$a;

            // Five-argument pattern: (id, username, firstName, lastName, verificationUrl)
            if ($e !== null) {
                $this->username = is_string($b) ? $b : '';
                $this->firstName = is_string($c) ? $c : '';
                $this->lastName = is_string($d) ? $d : '';
                $this->verificationUrl = (string)$e;
            }
            // Four-argument pattern: (id, firstName, lastName, verificationUrl)
            elseif ($d !== null) {
                $this->firstName = is_string($b) ? $b : '';
                $this->lastName = is_string($c) ? $c : '';
                $this->verificationUrl = (string)$d;
                // Try to lookup username from DB if available
                try {
                    $u = User::find($this->userId);
                    $this->username = $u->username ?? '';
                } catch (\Throwable $ex) {
                    $this->username = '';
                }
            }
            // Two/three-argument unexpected patterns -> fall back to lookup
            else {
                try {
                    $u = User::find($this->userId);
                    $this->username = $u->username ?? '';
                    $this->firstName = $u->first_name ?? '';
                    $this->lastName = $u->last_name ?? '';
                    $this->verificationUrl = $b ?? route('verification.verify', ['id' => $this->userId, 'hash' => sha1($u->active_code ?? '')]);
                } catch (\Throwable $ex) {
                    // leave defaults
                }
            }

            // Ensure verificationUrl if still empty
            if (empty($this->verificationUrl)) {
                try {
                    $u = User::find($this->userId);
                    if ($u) {
                        $this->verificationUrl = route('verification.verify', ['id' => $u->id, 'hash' => sha1($u->active_code ?? '')]);
                    }
                } catch (\Throwable $ex) {
                    // ignore
                }
            }

            return;
        }

        // Otherwise treat as (firstName, lastName, verificationUrl)
        $this->firstName = is_string($a) ? $a : '';
        $this->lastName = is_string($b) ? $b : '';
        $this->verificationUrl = (string)($c ?? $d ?? '');
    }

    public function build()
    {
        $user = (object) [
            'username' => $this->username ?? '',
            'first_name' => $this->firstName ?? '',
            'last_name' => $this->lastName ?? '',
        ];

        return $this->subject('Xác Thực Email - Samsung Shop')
            ->view('emails.verify')
            ->with(['user' => $user, 'verificationUrl' => $this->verificationUrl ?? '']);
    }
}
