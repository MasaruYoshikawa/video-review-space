<?php

namespace App\Livewire\Inquiry;

use Livewire\Component;
use App\Mail\SendToGroup;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;

class Index extends Component
{
    public $email = '';
    public $subject = '';
    public $body = '';

    public function render(): View
    {
        return view('livewire.inquiry.index');
    }

    public function sendInquiry(): void
    {
        $validated = $this->validate([
            'email' => ['required', 'email', 'max:50'],
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        Mail::to(config('app.admin_email'))
            ->queue(new SendToGroup($validated['body'] . ' mail address:' . $validated['email'], $validated['subject']));

        $this->reset(['email', 'subject', 'body']);
        session()->flash('message', '送信が完了しました。');
    }
}
