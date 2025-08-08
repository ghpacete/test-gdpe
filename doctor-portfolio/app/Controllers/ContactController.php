<?php

namespace App\Controllers;

use Core\View;
use App\Models\ContactMessage;

class ContactController
{
    public function showForm(): void
    {
        View::render('contact/index', [
            'title' => 'Contact — Dr. Jane Doe, MD',
            'metaDescription' => 'Get in touch to schedule an appointment or ask a question.',
            'errors' => [],
            'old' => [],
            'success' => null,
        ]);
    }

    public function submit(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $message = trim($_POST['message'] ?? '');

        $errors = [];
        if ($name === '') {
            $errors['name'] = 'Name is required.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'A valid email is required.';
        }
        if ($message === '') {
            $errors['message'] = 'Message cannot be empty.';
        }

        if ($errors) {
            View::render('contact/index', [
                'title' => 'Contact — Dr. Jane Doe, MD',
                'metaDescription' => 'Get in touch to schedule an appointment or ask a question.',
                'errors' => $errors,
                'old' => compact('name', 'email', 'message'),
                'success' => null,
            ]);
            return;
        }

        $contactMessage = new ContactMessage($name, $email, $message);
        $contactMessage->save();

        View::render('contact/index', [
            'title' => 'Contact — Dr. Jane Doe, MD',
            'metaDescription' => 'Get in touch to schedule an appointment or ask a question.',
            'errors' => [],
            'old' => [],
            'success' => 'Thank you for your message. We will get back to you shortly.',
        ]);
    }
}