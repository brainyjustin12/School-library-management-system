@extends('layouts.app')
@section('title','Edit Return')
@section('content')
<div class="card" style="max-width:520px">
  <h1>Edit Return #{{ $row->return_id }}</h1>
  <p><strong>Book:</strong> {{ $row->borrow->book->book_title ?? '-' }}<br>
     <strong>Borrower:</strong> {{ $row->borrow->borrower->borrower_names ?? '-' }}<br>
     <strong>Borrow Date:</strong> {{ $row->borrow->borrow_date ?? '-' }}</p>
  <form method="post" action="{{ route('returned.update',$row->return_id) }}">@csrf @method('PUT')
    <label>Return Date</label>
    <input type="date" name="return_date" value="{{ $row->return_date }}" required>
    <p><button type="submit">Update</button> <a class="btn" style="background:#64748b" href="{{ route('returned.index') }}">Cancel</a></p>
  </form>
</div>
@endsection
