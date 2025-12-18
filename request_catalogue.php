<?php include 'header.php'; ?>
<section class="hero-section_inner">
    <img class="img-fluid" src="images/digital-editions-banner.png" alt="him banner">

    <div class="hero_content_inner">
        <h2 class="main_head mb-3">The 2025 Digital Editions</h2>
        <p class="para sec_in_mb">A curated study of our latest rituals, objects, and bespoke services.</p>
    </div>
</section>

<section class="mt_60">
    <div class="container">
        <p class="text-center sub_head">To preserve the intimacy of our collection, access to the Digital Catalogue
            is granted via a unique security key valid for 30 days. Upon request, your personal credentials will be
            sent to your inbox. Should you wish to revisit the collection after your viewing window has closed, we
            invite you to renew your request</p>
    </div>
</section>
<section class="mt_60 mb_120">
    <div class="container">
        <div class="ct_form">
            <div class="row">
                <div class="col-lg-6">
                    <div class="ct_input">
                        <label for="fullName" class="sub_head">Full Name</label>
                        <input type="text" id="fullName" name="fullName" placeholder="Enter your Full Name"
                            pattern="[A-Za-z\s]{2,50}" required>
                    </div>
                </div>
                <!-- Email -->
                <div class="col-lg-6">
                    <div class="ct_input">
                        <label for="email" class="sub_head">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="Enter your Email Address" required>
                    </div>
                </div>

                <!-- Phone -->
                <div class="col-lg-6">
                    <div class="ct_input">
                        <label for="phone" class="sub_head">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="Enter your Phone Number"
                            pattern="[\+0-9\s\-]{7,15}" required>
                    </div>
                </div>

                <!-- Enquiry Type (Bootstrap dropdown) -->
                <div class="col-lg-6">
                    <div class="ct_input">
                        <label class="sub_head">Interest</label>

                        <select>
                            <option>Private Collection 1</option>
                            <option>Private Collection 2</option>
                            <option>Private Collection 3</option>
                            <option>Private Collection 4</option>
                        </select>

                    </div>
                </div>

                <!-- Submit -->
                <div class="col-12 text-center">
                    <button class="com_btn bg-transparent" type="submit">request private access</button>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'footer.php'; ?>