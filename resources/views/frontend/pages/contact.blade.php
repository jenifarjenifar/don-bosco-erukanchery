@extends('frontend.layouts.subpage')

@section('title', 'Contact Us')

@section('content')

<div class="page-title-area title-bg-eight">
    <div class="d-table">
        <div class="d-table-cell">
            <div class="container">
                <div class="title-item">
                    <h2>Contact</h2>
                    <ul>
                        <li>
                            <a href="{{ url('/') }}">Home</a>
                        </li>
                        <li>
                            <span>Contact</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="contact-info-area pt-100 pb-70">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-6 col-lg-4">
                <div class="contact-info">
                    <i class="icofont-location-pin"></i>
                    <span>Location:</span>
                    <a href="#">Don Bosco Mat Hr. Sec School</a>
                    <a href="#">27, Ethiraj Koil Street</a>
                    <a href="#">Erukkanchery, Chennai - 118</a>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="contact-info">
                    <i class="icofont-ui-call"></i>
                    <span>Phone:</span>
                    <a href="tel:04425572013">044 - 2557 2013</a>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="contact-info">
                    <i class="icofont-ui-email"></i>
                    <span>Email:</span>
                    <a href="mailto:donboscoerukkanchery118@gmail.com">donboscoerukkanchery118@gmail.com</a>  
                </div>
            </div>
        </div>
    </div>
</div>

<div class="contact-area pb-70">
    <div class="container">

        <!-- Success Message -->
        <div id="successMessage" class="alert alert-success d-none"></div>

        <!-- Error Message -->
        <div id="errorMessage" class="alert alert-danger d-none"></div>

        <form id="contactForm">
            @csrf

            <h2>Contact Us</h2>

            <div class="row">

                <div class="col-lg-6">
                    <div class="form-group">
                        <input type="text" name="name" class="form-control" placeholder="Name">
                        <small class="text-danger error-name"></small>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="form-group">
                        <input type="email" name="email" class="form-control" placeholder="Email">
                        <small class="text-danger error-email"></small>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="form-group">
                        <input type="text" name="phone" class="form-control" placeholder="Phone">
                        <small class="text-danger error-phone"></small>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="form-group">
                        <input type="text" name="subject" class="form-control" placeholder="Subject">
                        <small class="text-danger error-subject"></small>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="form-group">
                        <textarea name="message" class="form-control" rows="6" placeholder="Your Message"></textarea>
                        <small class="text-danger error-message"></small>
                    </div>
                </div>

                <div class="col-lg-12">
                    <button type="submit" class="btn common-btn" id="submitBtn">
                        Send Message
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<div class="map-area">
    <iframe id="map" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15542.335331429374!2d80.249109!3d13.12553!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a526509fa3ac521%3A0x9a116ad9602fe9a3!2sDON%20BOSCO%20MATRICULATION%20HR%20SEC%20SCHOOL%20%2C%20PAVITHRA%20HOSPITAL!5e0!3m2!1sen!2sus!4v1770879825349!5m2!1sen!2sus" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let form = this;
    let formData = new FormData(form);
    let submitBtn = document.getElementById('submitBtn');

    // Clear old errors
    document.querySelectorAll('small.text-danger').forEach(el => el.innerText = '');
    document.getElementById('successMessage').classList.add('d-none');
    document.getElementById('errorMessage').classList.add('d-none');

    submitBtn.innerText = "Sending...";
    submitBtn.disabled = true;

    fetch("{{ route('frontend.pages.contact-us-details') }}", {
        method: "POST",
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        },
        body: formData
    })
    .then(response => {
        if (response.status === 422) {
            return response.json().then(data => { throw data; });
        }
        return response.json();
    })
    .then(data => {

        if (data.status) {
            document.getElementById('successMessage').innerText = data.message;
            document.getElementById('successMessage').classList.remove('d-none');
            form.reset();
        }

        submitBtn.innerText = "Send Message";
        submitBtn.disabled = false;
    })
    .catch(error => {

        submitBtn.innerText = "Send Message";
        submitBtn.disabled = false;

        if (error.errors) {
            Object.keys(error.errors).forEach(key => {
                document.querySelector('.error-' + key).innerText = error.errors[key][0];
            });
        } else {
            document.getElementById('errorMessage').innerText = "Something went wrong. Please try again.";
            document.getElementById('errorMessage').classList.remove('d-none');
        }
    });
});
</script>
@endsection