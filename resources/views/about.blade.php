@extends("layouts.app")
@section("title")
    About
@endsection
@section("content")
 <main class="main-container about-section">
            <section id="profile">
                <div class="page-title">
                    <img src="./img/smile.svg" alt="Smile Icon">
                    <h2>Arbin.<span class="pink">profile</span></h2>
                </div>
                <p class="section-description">
                    Exploring pixels and code, one quality click at a time.
                </p>
                <div class="profile-container">
                    <div class="me-icon-container">
                        <img class="me-icon" src="./img/me-icon.gif"
                            alt="Icon of myself with my bear puppy, Coconut, on top of my head"
                            title="Icon of me and Coconut. Art credits to @wynn.draws">
                    </div>
                    <div class="terminal-container">
                        <div class="terminal-header">
                            <div id="terminal-title">Arbin.exe</div>
                            <div class="right-side-buttons">
                                <i class="fa-solid fa-window-minimize"></i>
                                <i class="fa-solid fa-window-restore"></i>
                                <i class="fa-solid fa-window-close"></i>
                            </div>
                        </div>
                        <div class="terminal-window">
                            <div class="statement">
                                <p class="input">
                                    Arbin.<span class="green">pronouns</span>
                                </p>
                                <p class="return">
                                    he/him
                                </p>
                            </div>
                            <div class="statement">
                                <p class="input">
                                    Arbin.<span class="green">location</span>
                                </p>
                                <p class="return">
                                    Madhyapur-thimi, Bhaktapur, Nepal
                                </p>
                            </div>
                            <!-- <div class="statement">
                                <p class="input">
                                    annie.<span class="green">resume</span>
                                </p>
                                <p class="return">
                                    <a href="/Annie-Wu-Resume.pdf" class="hyperlink">anniewu.pdf</a>
                                </p>
                            </div> -->
                            <div class="statement">
                                <p class="input">
                                    Arbin.<span class="green">languages</span>
                                </p>
                                <p class="return">
                                    [english, nepali, japanese]
                                </p>
                            </div>
                            <div class="statement">
                                <p class="input">
                                    Arbin.<span class="green">cameras</span>
                                </p>
                                <p class="return">
                                    [fujifilm x100v, olympus om-10 35mm, google pixel 8]
                                </p>
                            </div>
                            <div class="statement">
                                <p class="input">
                                    Arbin.<span class="green">bearPuppy</span>
                                </p>
                                <p class="return">
                                    <a target="_blank"
                                        href="https://www.instagram.com/coconut_bearpuppy/"
                                        class="hyperlink">puppu</a>
                                </p>
                            </div>
                            <div class="statement">
                                <p class="input bottom"><span></span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section id="education-experience">
                <div id="education" class="education-experience-container">
                    <h3>Education</h3>
                    <div class="education-experience-card">
                        <div class="card-info">
                            <h4 class="green">B.S. in Computer Application</h4>
                            <p>Tribhuvan University, Pulchowk</p>
                        </div>
                        <div class="card-description">
                            <h5>Achievements</h5>
                            <p>President's List</p>
                            <p>Dean's List</p>
                        </div>
                    </div>
                </div>
                <div id="experience" class="education-experience-container">
                    <h3>Experience</h3>
                    <div class="education-experience-card">
                        <div class="card-info">
                            <h4 class="green">Graphic Designer intern</h4>
                            <p>Third Eye Bakery</p>
                            <p class="date">May 2022 - july 2022</p>
                            <p><a href="https://get.popmenu.com/">Popmenu</a><br>
                                Remote</p>
                        </div>
                        <div class="card-description">
                            <h5>Banner Creation</h5>
                            <p>Designing the bakery based banners and social media post regarding Bakery goods like cake, peastries, etc</p>
                            <p>Collaborated with cheafs from the bakery</p>
                            <p>Create and maintain designs of the posts
                            </p>
                            
                        </div>
                    </div>
                    
            </section>
            <section id="tech-stack">
                <h3>Tech Stack</h3>
                <div class="tech-stack-container">
                    <div class="skill">
                        <img src="./img/git.svg" alt="Git Icon"><span>Git</span>
                    </div>
                    <div class="skill">
                        <img src="./img/html5.svg" alt="HTML5 Icon"><span>HTML5</span>
                    </div>
                    <div class="skill">
                        <img src="./img/css3.svg" alt="CSS3 Icon"><span>CSS3</span>
                    </div>
                    <div class="skill">
                        <img src="./img/java.svg" alt="Java Icon"><span>Java</span>
                    </div>
                    <div class="skill">
                        <img src="./img/python.svg" alt="Python Icon"><span>Python</span>
                    </div>
                    <div class="skill">
                        <img src="./img/vscode.svg" alt="VS Code Icon"><span>VS Code</span>
                    </div>
                    <div class="skill">
                        <img src="./img/computer.svg" alt="Computer Icon"><span>PC
                            Hardware</span>
                    </div>
                    <div class="skill">
                        <img src="./img/windows.svg" alt="Windows Icon"><span>Windows OS</span>
                    </div>
                    <div class="skill">
                        <img src="./img/android.svg" alt="Android Icon"><span>Android OS</span>
                    </div>
                    <div class="skill">
                        <img src="./img/ios.svg" alt="iOS Icon"><span>iOS</span>
                    </div>
                    
                    <div class="skill">
                        <img src="./img/phpicon.svg" alt="php Icon"><span>PHP</span>
                    </div>
                   
                    <div class="skill">
                        <img src="./img/laravel.svg" alt="laravel Icon"><span>Laravel</span>
                    </div>
                   
                    
                    <!-- <div class="skill">
                        <img src="./img/.svg" alt=""><span></span>
                    </div> -->
                </div>
            </section>
            <section id="all-social-media">
                <h3>Contact</h3>
                <p class="section-description">
                    Here are all the places you can find me on the
                    internet.
                </p>
                <div class="social-media-list">
                    <a href="https://www.linkedin.com/in/ZionTan/" class="social-media-item">
                        <i class="fa-brands fa-linkedin-in"></i>
                        LinkedIn
                    </a>
                    <a href="https://github.com/Zion Tan" class="social-media-item">
                        <i class="fa-brands fa-github"></i>
                        GitHub
                    </a>
                    <a href="https://codepen.io/ZionTan" class="social-media-item">
                        <i class="fa-brands fa-codepen"></i>
                        CodePen
                    </a>
                    <a href="https://www.instagram.com/Ziontan/" class="social-media-item">
                        <i class="fa-brands fa-instagram"></i>
                        Instagram
                    </a>
                    <a href="https://www.flickr.com/people/zionTan/"
                        class="social-media-item">
                        <i class="fa-brands fa-flickr"></i>
                        Flickr
                    </a>
                    <a href="arbinbhasima1@gmail.com" class="social-media-item">
                        <i class="fa-solid fa-envelope"></i>
                        Email
                    </a>
                </div>
            </section>
        </main>


@endsection