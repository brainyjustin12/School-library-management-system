@extends('layouts.app')
@section('title','Report')
@section('content')
<div class="card">
  <h1>Borrowed & Returned Books per Borrower</h1>
  <table>
    <tr><th>Borrower Name</th><th>Book Title</th><th>Borrow Date</th><th>Return Date</th><th>Status</th></tr>
    @forelse($rows as $r)
      <tr>
        <td>{{ $r->borrower_name }}</td>
        <td>{{ $r->book_title }}</td>
        <td>{{ $r->borrow_date }}</td>
        <td>{{ $r->return_date ?? '—' }}</td>
        <td>{{ $r->return_date ? 'Returned' : 'Outstanding' }}</td>
      </tr>
    @empty
      <tr><td colspan="5" style="text-align:center;color:#64748b">No records yet</td></tr>
    @endforelse
  </table>
</div>
@endsection
