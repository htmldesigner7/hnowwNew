<?php include 'header.php'; ?>

<section class="hero-section_inner">
    <img class="img-fluid" src="images/blessing-library-banner.png" alt="him banner">

    <div class="hero_content_inner">
        <h2 class="main_head mb-3">The Blessing Library</h2>
        <p class="para sec_in_mb">Audio-poetic rituals to anchor the soul.</p>
    </div>
</section>

<section class="mt_80 mb_120">
    <div class="container">

        <div class="section_header text-start">
            <div class="gesture_filter">
                <div class="gesture_filter_child">
                    <h3 class="gesture_title">SEEKING A BLESSING OF</h3>

                    <select class="dropdown">
                        <option>Love & Union</option>
                        <option>A Friend</option>
                        <option>My Partner</option>
                        <option>My Colleague</option>
                    </select>
                </div>
                <div class="gesture_filter_child">
                    <h3 class="gesture_title">TO HONOR</h3>

                    <select class="dropdown">
                        <option>A Wedding</option>
                        <option>A Friend</option>
                        <option>My Partner</option>
                        <option>My Colleague</option>
                    </select>
                </div>

                <div class="gesture_filter_child">
                    <h3 class="gesture_title">Around</h3>

                    <select class="dropdown">
                        <option>VIEWABLE AS</option>
                        <option>A Friend</option>
                        <option>My Partner</option>
                        <option>My Colleague</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="gesture_box" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                    <img class="img-fluid mb-4" src="images/audio-1.png" alt="images">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="sub_head">BAAZGASHT</h3>
                            <p>Return to the Moonlight</p>
                        </div>
                        <div>
                            <img src="./images/volume.svg" alt="" width="33" height="30">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="gesture_box" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                    <img class="img-fluid mb-4" src="images/audio-2.png" alt="images">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="sub_head">ASHRAYA</h3>
                            <p>Within the Palm</p>
                        </div>
                        <div>
                            <img src="./images/volume.svg" alt="" width="33" height="30">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="gesture_box" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                    <img class="img-fluid mb-4" src="images/audio-4.png" alt="images">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="sub_head">SHYAM</h3>
                            <p>At the Threshold of Dusk</p>
                        </div>
                        <div href="#">
                            <img src="./images/volume.svg" alt="" width="33" height="30">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="gesture_box" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                    <img class="img-fluid mb-4" src="images/audio-5.png" alt="images">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="sub_head">ZAHRA</h3>
                            <p>An Offering of Roses</p>
                        </div>
                        <div href="#">
                            <img src="./images/volume.svg" alt="" width="33" height="30">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="gesture_box" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                    <img class="img-fluid mb-4" src="images/audio-3.png" alt="images">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="sub_head">ASHRAYA</h3>
                            <p>Within the Palm</p>
                        </div>
                        <div href="#">
                            <img src="./images/volume.svg" alt="" width="33" height="30">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="gesture_box" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                    <img class="img-fluid mb-4" src="images/audio-6.png" alt="images">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="sub_head">SHYAM</h3>
                            <p>At the Threshold of Dusk</p>
                        </div>
                        <div href="#">
                            <img src="./images/volume.svg" alt="" width="33" height="30">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal -->
<div class="modal fade audio_modal" id="staticBackdrop" tabindex="-1" aria-labelledby="staticBackdropLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="audio-card">
                    <div class="audio-image">
                        <img src="./images/audio-1.png" alt="BAAZGASHT" loading="lazy" class="img-fluid">
                    </div>

                    <div class="audio-content">
                        <div class="d-flex align-items-center justify-content-between my-3">
                            <div class="text-start">
                                <h3 class="song_title">BAAZGASHT</h3>
                                <h6 class="song_phrase">Return to the Moonlight</h6>
                            </div>
                            <div>
                                <img src="./images/volume.svg" alt="volume" width="33" height="30">
                            </div>
                        </div>

                        <p>
                            May you find stillness with each sunset, a gentle returning.
                            A quiet glow on the towers and temple domes. May it lead you
                            back to where your spirit is known, crescent and radiant,
                            whispering the language of your own soul.
                        </p>

                        <!-- AUDIO -->
                        <audio id="audio">
                            <source src="./images/Surili_Akiyon_Wale_Veer.mp3" type="audio/mpeg">
                            Your browser does not support audio.
                        </audio>

                        <!-- TIME -->
                        <div class="audio-meta">
                            <span id="currentTime">0:00</span>
                            <span id="remainingTime">-0:00</span>
                        </div>

                        <!-- PROGRESS -->
                        <div class="progress-bar" id="progressBar">
                            <span id="progress"></span>
                        </div>

                        <!-- CONTROLS -->
                        <div class="controls">
                            <button class="icon">⏮</button>

                            <button class="play" id="playBtn">▶</button>

                            <button class="icon">⏭</button>
                        </div>

                        <a class="com_btn">GIFT THIS BLESSING</a>

                        <div class="audio-links mt-4">
                            <a href="#">Transcript</a>
                            <span>|</span>
                            <a href="#">Share this <svg width="20" height="22" viewBox="0 0 20 22" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12.75 5.25L6.75 8.75M6.75 12.75L12.75 16.25M15.75 6.75C14.0931 6.75 12.75 5.40685 12.75 3.75C12.75 2.09315 14.0931 0.75 15.75 0.75C17.4069 0.75 18.75 2.09315 18.75 3.75C18.75 5.40685 17.4069 6.75 15.75 6.75ZM15.75 20.75C14.0931 20.75 12.75 19.4069 12.75 17.75C12.75 16.0931 14.0931 14.75 15.75 14.75C17.4069 14.75 18.75 16.0931 18.75 17.75C18.75 19.4069 17.4069 20.75 15.75 20.75ZM3.75 13.75C2.09315 13.75 0.75 12.4069 0.75 10.75C0.75 9.0931 2.09315 7.75 3.75 7.75C5.40685 7.75 6.75 9.0931 6.75 10.75C6.75 12.4069 5.40685 13.75 3.75 13.75Z"
                                        stroke="#B58A46" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
const modal = document.getElementById("staticBackdrop");
const audio = document.getElementById("audio");
const playBtn = document.getElementById("playBtn");
const progressBar = document.getElementById("progressBar");
const progress = document.getElementById("progress");
const currentTimeEl = document.getElementById("currentTime");
const remainingTimeEl = document.getElementById("remainingTime");

let wasPlaying = false; // track state

// Play / Pause
playBtn.addEventListener("click", () => {
    if (audio.paused) {
        audio.play();
        playBtn.textContent = "⏸";
    } else {
        audio.pause();
        playBtn.textContent = "▶";
    }
});

// Update progress
audio.addEventListener("timeupdate", () => {
    const percent = (audio.currentTime / audio.duration) * 100;
    progress.style.width = percent + "%";

    currentTimeEl.textContent = formatTime(audio.currentTime);
    remainingTimeEl.textContent =
        "-" + formatTime(audio.duration - audio.currentTime);
});

// Seek
progressBar.addEventListener("click", (e) => {
    const width = progressBar.clientWidth;
    const clickX = e.offsetX;
    audio.currentTime = (clickX / width) * audio.duration;
});

// On audio end
audio.addEventListener("ended", () => {
    playBtn.textContent = "▶";
    progress.style.width = "0%";
});

// 👉 MODAL CLOSE → PAUSE AUDIO
modal.addEventListener("hidden.bs.modal", () => {
    wasPlaying = !audio.paused; // store state
    audio.pause();
    playBtn.textContent = "▶";
});

// 👉 MODAL OPEN → RESUME IF IT WAS PLAYING
modal.addEventListener("shown.bs.modal", () => {
    if (wasPlaying) {
        audio.play();
        playBtn.textContent = "⏸";
    }
});

function formatTime(time) {
    if (isNaN(time)) return "0:00";
    const minutes = Math.floor(time / 60);
    const seconds = Math.floor(time % 60)
        .toString()
        .padStart(2, "0");
    return `${minutes}:${seconds}`;
}
</script>


<?php include 'footer.php'; ?>