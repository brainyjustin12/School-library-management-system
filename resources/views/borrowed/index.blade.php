@extends('layouts.app')
@section('title','Borrowed')
@section('content')
<div class="card">
  <h1>Record Borrowing</h1>
  <form method="post" action="{{ route('borrowed.store') }}">@csrf
    <div class="grid">
      <div><label>Book</label>
        <select name="book_code" required>
          <option value="">-- choose --</option>
          @foreach($books as $b)<option value="{{$b->book_code}}">{{$b->book_code}} — {{$b->book_title}}</option>@endforeach
        </select>
      </div>
      <div><label>Borrower</label>
        <select name="borrower_id" required>
          <option value="">-- choose --</option>
          @foreach($borrowers as $b)<option value="{{$b->borrower_id}}">{{$b->borrower_id}} — {{$b->borrower_names}}</option>@endforeach
        </select>
      </div>
      <div><label>Borrow Date</label><input type="date" name="borrow_date" value="{{ date('Y-m-d') }}" required></div>
    </div>
    <p><button type="submit">Insert</button></p>
  </form>
</div>
<div class="card">
  <h2>Borrowed Books</h2>
  <table><tr><th>#</th><th>Book</th><th>Borrower</th><th>Date</th></tr>
  @foreach($rows as $r)<tr><td>{{$r->borrow_id}}</td><td>{{$r->book->book_title ?? '-'}}</td><td>{{$r->borrower->borrower_names ?? '-'}}</td><td>{{$r->borrow_date}}</td></tr>@endforeach
  </table>
</div>
@endsection
