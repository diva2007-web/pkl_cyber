<?php
namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // tampil daftar contact (admin)
    public function index()
    {
        $contacts = Contact::latest()->paginate(10);
        return view('admin.contacts.index', compact('contacts'));
    }

    // tampil detail pesan (admin)
    public function show(Contact $contact)
    {
        return view('admin.contacts.show', compact('contact'));
    }

    // hapus pesan (admin)
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('admin.contacts.index')->with('success', 'Pesan berhasil dihapus.');
    }

    // simpan pesan dari frontend
   public function create()
{
    return view('user.contact.create'); // halaman frontend khusus contact
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'subject' => 'required|string|max:255',
        'message' => 'required',
    ]);

    Contact::create($request->all());

    return redirect()->route('user.contact.create')->with('success', 'Pesan berhasil dikirim!');
}

}
