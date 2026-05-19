@extends('layouts.app')
@section('title','Returned')
@section('content')
<div class="card">
  <h1>Record Return</h1>
  <p style="font-size:13px;color:#64748b">Returns are tied to a previous borrow — this guarantees the book was borrowed and links to the same borrower.</p>
  <form method="post" action="{{ route('returned.store') }}">@csrf
    <div class="grid">
      <div><label>Borrow record</label>
        <select name="borrow_id" required>
          <option value="">-- choose outstanding borrow --</option>
          @foreach($borrows as $b)
            <option value="{{$b->borrow_id}}">#{{$b->borrow_id}} — {{$b->book->book_title ?? ''}} / {{$b->borrower->borrower_names ?? ''}} ({{$b->borrow_date}})</option>
          @endforeach
        </select>
      </div>
      <div><label>Return Date</label><input type="date" name="return_date" value="{{ date('Y-m-d') }}" required></div>
    </div>
    <p><button type="submit">Insert</button></p>
  </form>
</div>
<div class="card">
  <h2>Returned Books</h2>
  <table>
    <tr><th>#</th><th>Book</th><th>Borrower</th><th>Borrow Date</th><th>Return Date</th><th>Actions</th></tr>
    @foreach($rows as $r)
      <tr>
        <td>{{$r->return_id}}</td>
        <td>{{$r->borrow->book->book_title ?? '-'}}</td>
        <td>{{$r->borrow->borrower->borrower_names ?? '-'}}</td>
        <td>{{$r->borrow->borrow_date ?? '-'}}</td>
        <td>{{$r->return_date}}</td>
        <td>
          <a class="btn btn-sm" href="{{ route('returned.edit',$r->return_id) }}">Edit</a>
          <form method="post" action="{{ route('returned.destroy',$r->return_id) }}" style="display:inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')
            <button class="btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
    @endforeach
  </table>
</div>
@endsection
