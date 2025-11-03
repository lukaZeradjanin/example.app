@extends('layouts.app')


@section('title', $task->title)

@section('content')
<div class="mb-4">

    <a href="{{route('task.index')}}" class="link"><- Go back to home</a>
</div>
<p class="mb-4 text-slate-700">{{$task->description}}</p>

@if ($task->long_description)

<p>{{$task->long_description}}</p>
@endif

<p class="mb-4 text-slate-500">{{$task->created_at->diffForHumans()}}  ""  {{$task->updated_at->diffForHumans()}}</p>



<p class="mb-4">
@if ($task->completed)
<span class="font-medium text-green-500">Completed</span>
@else
<span class="font-medium text-red-500">Not Completed</span>

@endif


</p>

<div class="flex gap-2">
    <a href="{{route('task.edit',['task'=> $task->id])}}"
        class="btn">Edit </a>



    <form method="POST" action="{{route('task.toggleComplete',['task' =>$task])}}">
        @csrf
        @method('PUT')
        <button type="submit" class="btn">
            Mark as {{ $task->completed ? 'not completed' : 'completed'}}
        </button>
    </form>



<form action="{{route('task.destroy', ['task' => $task])}}" method="POST">

    @csrf

    @method('delete')
    <button type="submit" class="btn">Delete</button>
</form>

</div>
@endsection
