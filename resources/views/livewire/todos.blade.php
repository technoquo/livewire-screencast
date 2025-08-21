<div>
    <form wire:submit.prevent="add">
        <input type="text" wire:model="todo" placeholder="Add a new todo" />
        <button type="submit">Add</button>
    </form>
   <ul>
    @foreach($todos as $todo)
        <li>
            <span>{{ $todo }}</span>

        </li>
    @endforeach
   </ul>
</div>
