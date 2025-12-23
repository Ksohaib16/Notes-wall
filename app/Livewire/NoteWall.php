<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Note;

class NoteWall extends Component
{
    public $email = '';
    public $noteContent = '';
    public $currentUser = null;
    public $notes = [];
    public $step = 'email'; // email, verify, wall
    public $verificationCode = '';
    public $enteredCode = '';
    public $errorMessage = '';
    public $successMessage = '';

    public function submitEmail()
    {
        $this->validate(['email' => 'required|email']);

        $code = rand(100000, 999999);

        $user = User::firstOrCreate(
            ['email' => $this->email],
            ['verification_code' => $code, 'verified' => false]
        );

        // Update code even if user exists
        $user->update(['verification_code' => $code]);

        $this->currentUser = $user;
        $this->verificationCode = $code;
        $this->step = 'verify';
        $this->successMessage = "Verification code: $code";
        $this->errorMessage = '';
    }

    public function verifyCode()
    {
        if ((string)$this->enteredCode === (string)$this->verificationCode) {
            $this->currentUser->update(['verified' => true]);
            $this->currentUser->refresh();
            $this->step = 'wall';
            $this->loadNotes();
            $this->successMessage = 'Email verified! Write your note.';
            $this->errorMessage = '';
        } else {
            $this->errorMessage = 'Invalid code';
            $this->successMessage = '';
        }
    }

    public function addNote()
    {
        $this->validate(['noteContent' => 'required|min:3|max:500']);

        Note::create([
            'user_id' => $this->currentUser->id,
            'content' => $this->noteContent
        ]);

        $this->noteContent = '';
        $this->loadNotes();
        $this->successMessage = 'Note added!';
    }

    public function loadNotes()
    {
        $this->notes = Note::with('user')
            ->latest()
            ->get()
            ->toArray();
    }

    public function deleteNote($noteId)
    {
        $note = Note::find($noteId);
        if ($note && $note->user_id === $this->currentUser->id) {
            $note->delete();
            $this->loadNotes();
            $this->successMessage = 'Note deleted!';
        }
    }

    public function render()
    {
        return view('livewire.note-wall');
    }
}
