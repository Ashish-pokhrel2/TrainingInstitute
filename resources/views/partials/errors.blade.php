@if($errors->any())
    <div class="alert-error">
        <h3 class="mb-2 font-semibold">Please fix the following errors:</h3>
        <ul class="list-disc space-y-1 pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
