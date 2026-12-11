<section id="form_contact" class="{{@$background}}">
    <div class="wrap_section form_contact">
        <div class="container">
            <form method="POST" enctype="multipart/form-data" action="{{route('contact-us.store')}}">
                @csrf
                <div class="row">
                    <div class="col-12 col-md-3 d-flex flex-column align-items-lg-end align-items-md-start align-items-center justify-content-start space_padding_r">
                        <h3 class="f-family2 text-center text-lg-end"><span class="t-style-italic pe-3">Talk</span> <br><span> to us!</span></h3>
                        <h6>What are you working on?</h6>
                    </div>
                    <div class="col-12 col-md-9">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <input type="text" name="name" class="form-control form-control-lg" placeholder="Your Name">
                                </div>
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control form-control-lg" placeholder="Email Address">
                                </div>
                                <div class="form-group">
                                    <input type="number" name="phone" class="form-control form-control-lg" placeholder="Contact Number">
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <textarea name="message" class="form-control" rows="4" placeholder="What can we help you with?"></textarea>
                                </div>
                                <div class="d-flex align-items-start justify-content-end">
                                    <button class="btn-primary t-white" type="submit">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>