<form id="enquiryForm" class="enquiry-form" action="{{ route('enquiry.store') }}" method="post">
    @csrf
    <div class="row">
        <div class="col-md-6">
            <label for="courseFirstName" class="form-label">First Name</label>
            <input type="text" class="form-control" id="courseFirstName" name="firstname" required pattern="[A-Za-z\s]+"
                title="Only alphabets are allowed">
        </div>
        <div class="col-md-6">
            <label for="courseLastName" class="form-label">Last Name</label>
            <input type="text" class="form-control" id="courseLastName" name="lastname" required pattern="[A-Za-z\s]+"
                title="Only alphabets are allowed">
        </div>
        <div class="col-md-6">
            <label for="courseEmail" class="form-label">Email</label>
            <input type="email" class="form-control" id="courseEmail" name="email" required>
        </div>
        <div class="col-md-6">
            <label for="coursePhone" class="form-label">Phone Number</label>
            <input type="tel" class="form-control" id="coursePhone" name="phone" required pattern="[0-9+\s\-()]+"
                title="Only numbers are allowed">
        </div>
    </div>
    <div class="mb-3">
        <label for="courseMessage" class="form-label">Message</label>
        <textarea class="form-control" id="courseMessage" name="message" rows="4" placeholder="Type your message..."
            required></textarea>
    </div>
    <input type="hidden" id="recaptcha_response" name="recaptcha_response">
    <input type="hidden" id="page_url" name="page_url" value="{{ url()->current() }}">
    <input type="hidden" name="program" value="{{ $program ?? '' }}">
    <input type="hidden" name="formFragment" value="enquiry">


    <button type="submit" class="btn d-block w-100 text-center bg-violet">Submit</button>
</form>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-pill mt-4" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" style="transform: scale(0.85);" data-bs-dismiss="alert"
            aria-label="Close"></button>
    </div>
@endif

<!-- Error Messages -->
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show rounded-pill mt-4" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" style="transform: scale(0.85);" data-bs-dismiss="alert"
            aria-label="Close"></button>
    </div>
@endif

