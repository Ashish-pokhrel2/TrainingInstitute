@if($errors->any())
    <div class="alert-error">
        <h3>Please fix the following errors:</h3>
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
