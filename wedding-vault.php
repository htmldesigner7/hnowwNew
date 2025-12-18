<?php include 'header.php'; ?>
<style>
.wedding_vault {
    background: url('./images/wedding_vault.png'), no-repeat center center/contain;
    padding-top: 150px;
    text-align: center;
    height: 100vh;
    position: relative;
}

.wedding_h2 {
    color: #F2D8D9;
    font-family: var(--heading-font);
    font-size: 34px;
    font-style: italic;
    font-weight: 600;
    line-height: normal;
}

.wedding_vault_form input {
    width: 600px;
    padding: 24px;
    border: 1px solid #F8F8F4;
    background: rgba(200, 181, 141, 0.30);
    text-align: center;
    margin: 34px auto 24px auto;
    color: #fff;

    font-size: 24px;
    font-weight: 400;
    line-height: 28px;
}

.wedding_vault_form input::placeholder {
    color: #fff;
}

.wedding_btn {
    width: 230px;
    height: 230px;
    border-radius: 50%;
    background-color: var(--secondary-color);
    text-align: center;
    color: white;
    display: flex;
    flex-direction: column;
    gap: 14px;
    align-items: center;
    justify-content: center;
    padding: 14px;
    position: absolute;
    bottom: 2%;
    right: 2%;
    transition: transform 0.35s cubic-bezier(.34, 1.56, .64, 1);
}

.wedding_btn:hover {
    transform: scale(1.06);
}
</style>
<section class="wedding_vault">
    <div class="container">
        <h1 class="main_head">The H Noww Wedding Vault</h1>
        <h2 class="wedding_h2 mb-4">A private curation of ceremonial objects, heirloom gifts, and bespoke hampers for
            modern
            weddings.</h2>
        <p class="text-white">This space is reserved for brides, grooms, and planners working directly with H Noww.<br>
            Enter your access code to explore our private Wedding Vault.</p>
        <div class="wedding_vault_form">
            <form action="">
                <input type="email" placeholder="Enter your email address"> <br>
                <button type="submit" class="com_btn">UNLOCK THE VAULT</button>
            </form>
        </div>
    </div>
    <a class="wedding_btn" href="javascript:void(0);">
        <div>
            Don’t have a code? Request access from the H Noww Wedding Concierge.
        </div>
        <div><svg width="31" height="31" viewBox="0 0 31 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M29.9974 1L1 29.9974M29.9974 1H7.69171M29.9974 1V23.3057" stroke="white" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
    </a>
</section>
<?php include 'footer.php'; ?>