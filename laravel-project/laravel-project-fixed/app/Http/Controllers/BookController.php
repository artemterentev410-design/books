<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Throwable;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('user')->latest()->paginate(5);

        return view('books', compact('books'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string'],
        ]);

        $book = Book::create([
            'name' => $data['name'],
            'price' => $data['price'],
            'description' => $data['description'],
            'user_id' => Auth::id(),
        ]);

        $recipient = config('mail.notification_to');

        if (!$recipient) {
            return redirect()->route('books.index')
                ->with('warning', 'Книга добавлена, но адрес для уведомлений не указан. Заполните MAIL_NOTIFICATION_TO в файле .env.');
        }

        try {
            Mail::raw(
                "Добавлена новая книга.\n\nНазвание: {$book->name}\nЦена: {$book->price}\nОписание: {$book->description}\nДобавил: " . Auth::user()->name . " (" . Auth::user()->email . ")",
                function ($message) use ($recipient, $book) {
                    $message->to($recipient)
                        ->subject('Добавлена новая книга: ' . $book->name);
                }
            );

            return redirect()->route('books.index')
                ->with('success', 'Книга успешно добавлена! Уведомление отправлено на электронную почту.');
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('books.index')
                ->with('warning', 'Книга добавлена, но письмо отправить не удалось. Проверьте настройки SMTP в файле .env.');
        }
    }
}
