@extends('layouts.app')
@section('title','Borrowers')
@section('content')
<div class="card">
  <h1>Add Borrower</h1>
  <form method="post" action="{{ route('borrowers.store') }}">@csrf
    <div class="grid">
      <div><label>Borrower ID (PK)</label><input name="borrower_id" required></div>
      <div><label>Names</label><input name="borrower_names" required></div>
      <div><label>Category</label><input name="category" required></div>
      <div><label>Contact Number</label><input name="contact_number" required></div>
    </div>
    <p><button type="submit">Insert</button></p>
  </form>
</div>
<div class="card">
  <h2>Borrowers</h2>
  <table><tr><th>ID</th><th>Names</th><th>Category</th><th>Contact</th></tr>
  @foreach($borrowers as $b)<tr><td>{{$b->borrower_id}}</td><td>{{$b->borrower_names}}</td><td>{{$b->category}}</td><td>{{$b->contact_number}}</td></tr>@endforeach
  </table>
</div>
@endsection
