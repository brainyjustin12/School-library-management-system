@extends('layouts.app')
@section('title','Books')
@section('content')
<div class="card">
  <h1>Add Book</h1>
  <form method="post" action="{{ route('books.store') }}">@csrf
    <div class="grid">
      <div><label>Book Code (PK)</label><input name="book_code" required></div>
      <div><label>Title</label><input name="book_title" required></div>
      <div><label>Author</label><input name="book_author" required></div>
      <div><label>Category</label><input name="book_category" required></div>
      <div><label>Publisher</label><input name="publisher" required></div>
      <div><label>Quantity</label><input type="number" name="quantity" min="0" value="1" required></div>
    </div>
    <p><button type="submit">Insert</button></p>
  </form>
</div>
<div class="card">
  <h2>Books</h2>
  <table><tr><th>Code</th><th>Title</th><th>Author</th><th>Category</th><th>Publisher</th><th>Qty</th></tr>
  @foreach($books as $b)<tr><td>{{$b->book_code}}</td><td>{{$b->book_title}}</td><td>{{$b->book_author}}</td><td>{{$b->book_category}}</td><td>{{$b->publisher}}</td><td>{{$b->quantity}}</td></tr>@endforeach
  </table>
</div>
@endsection
