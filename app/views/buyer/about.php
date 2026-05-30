<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="../../../public/assets/css/about.css">
    <link rel="stylesheet" href="../../../public/assets/css/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="icon" type="image/png" href="../../../public/assets/img/icon.png">
</head>
<body>
    <?php
        include_once dirname(__DIR__, 2) . '/helpers/Auth.php';

        if (Auth::role("admin") && Auth::role("artist")){
            header("Location: ../error/index.php") ; 
        }
     ?>
    <header id="header">
        <div class="header-container">
            <div class="right-section">
                <nav>
                    <a href="index.php">Home</a>
                    <a href="about.php" class="here">About Us</a>
                    <a href="wall.php" >Exhibition</a>
                </nav>
            </div>
            <div class="logo-center">
                <img src="../../../public/assets/img/Gemini_Generated_Image_wdfsbtwdfsbtwdfs.png" alt="">
            </div>
            <div class="left-section">
                <?php
                    if (Auth::check()) {?>
                    <div class="profile-icon bord" title="Profile" id="profileIcon" >
                    <button><i class="fa-solid fa-user"></i></button>
                </div>
                    <?php } else { ?>
                        <div class="auth-buttons">
                    <button id="lo" class="auth-btn">Login</button>
                    <button id="so" class="auth-btn primary">Sign Up</button>
                </div>
                    <?php } ?>
                <div class="bord">
                    <button id="dark">
                        <i class="far fa-moon"></i>
                        <i class="far fa-sun"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>
    <section class="hero">
        <div class="container">
            <h1>About Us</h1>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="intro-text fade-in">
                <strong>Welcome To Art</strong><br><br>
                Art D'Égypte was established by the French-Egyptian curator Nadine Abdel Ghaffar as a privately owned multidisciplinary firm that aimed to support Egyptian arts and cultural initiatives. The company soon became a powerhouse on the Egyptian cultural calendar with diverse initiatives across many disciplines.
            </div>
            <div class="logo-center fade-in">
                <img src="https://artdegypte.org/wp-content/uploads/2019/06/black-logo.png" alt="Art D'Égypte Logo">
            </div>
            <div class="intro-text fade-in">
                Culturvator was born out of a need to extend the reach of Art D'Égypte and bring all these initiatives together under one umbrella. It is a multi-disciplinary cultural platform that works with private and public entities to activate spaces for cultural promotion across all creative disciplines, spanning everything from visual arts and film to heritage, design, and music. The core of the Culturvator model is to foster and promote new collaborations across the global creative industry with the aim of building new connections and cultural experiences for a global audience.
            </div>
            <div class="intro-text fade-in">
            This project aims to establish a robust digital platform dedicated to supporting and promoting the Egyptian arts and cultural scene, drawing inspiration from the mission of fostering art connections and supporting artists. It functions as a specialized online exhibition and auction marketplace, serving as a bridge to connect Egyptian artists with a global audience of collectors and buyers.
            The system facilitates direct transactions where Artists can post their work for auction, and Buyers can place competitive bids. The platform's integrity is maintained by designated Admins who manage user accounts and curate all artwork posts to ensure a high-quality, professional environment.
        </div>
    </section>
    <section class="section section-alt">
        <div class="container">
            <h2 class="section-title">Art D'Égypte's Flagship Event</h2>
            <div class="intro-text">
                Art D'Égypte's flagship event is its iconic yearly exhibition in a historic Egyptian location to shed light on the country's abundant cultural heritage and connect the art of Egypt's past with that of the 21st century.<br><br>
                Forever Is Now .02 is the fifth edition and follows four highly successful iterations:
            </div>
            <div class="exhibitions-grid">
                <div class="exhibition-card">
                    <img src="https://artdegypte.org/wp-content/uploads/2025/08/eternal-light.webp" alt="Eternal Light">
                    <div class="overlay">
                        <h3>Eternal Light at the Egyptian Museum (2017)</h3>
                    </div>
                </div>
                <div class="exhibition-card">
                    <img src="https://artdegypte.org/wp-content/uploads/2025/08/Everything-transformed.webp" alt="Everything Transforms">
                    <div class="overlay">
                        <h3>Nothing Vanishes, Everything Transforms at the Manial Palace (2018)</h3>
                    </div>
                </div>
                <div class="exhibition-card">
                    <img src="https://artdegypte.org/wp-content/uploads/2025/08/6811TUlihIlb2MNVuw5Q.webp" alt="Reimagined Narratives">
                    <div class="overlay">
                        <h3>Reimagined Narratives on al-Mu'izz Street (2019)</h3>
                    </div>
                </div>
                <div class="exhibition-card">
                    <img src="https://artdegypte.org/wp-content/uploads/2025/08/foreverisnow1.webp" alt="Forever Is Now">
                    <div class="overlay">
                        <h3>Forever Is Now at the Pyramids of Giza (2021)</h3>
                    </div>
                </div>
            </div>
            <div class="intro-text" style="margin-top: 60px;">
                Since 2019, Art D'Égypte has extended its reach abroad, promoting Egyptian artists internationally at art fairs such as Abu Dhabi Art and ArtGenève, holding exhibitions abroad, and launching several initiatives such as podcasts and lecture series to raise interest in Egyptian art at different levels and for varied audiences.<br><br>
                By raising awareness, Art D'Égypte's target is to help preserve Egypt's heritage and advance the international profile of modern and contemporary Egyptian art, presenting a different view of Egypt to the world. Every aspect of Art D'Égypte's projects is designed with sustainability and community in mind. Free lectures and panels and community engagement programs have helped hundreds of young people from the neighbourhoods surrounding the historic sites acquire a sense of ownership and pride in the initiatives and in their shared heritage, thus promoting site sustainability.<br><br>
                This commitment to inclusivity and accessibility aligns with UNESCO's Convention on the Protection and Promotion of the Diversity of Cultural Expressions and has resulted in Art D'Égypte operating under <a href="https://www.unesco.org/en" class="unesco-link" target="_blank">UNESCO</a> patronage since 2019.
            </div>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <h2 class="section-title">What We Do</h2>
            <div class="services-grid">
                <div class="service-item fade-in">
                    <img src="https://artdegypte.org/wp-content/uploads/2025/08/Art-Acquisition-1024x682.webp" alt="Art Acquisition">
                    <div class="service-content">
                        <h3>Art Acquisition</h3>
                        <p>We provide one point of contact for the world of art through our database of galleries, museums, and international, regional and local artists at various career stages. We bring the expertise accumulated through years of selective recruiting and outreach with painters, photographers, sculptors, and designers to each and every project.</p>
                    </div>
                </div>
                <div class="service-item fade-in">
                    <img src="https://artdegypte.org/wp-content/uploads/2025/08/Collection-Management-1024x682.webp" alt="Collection Management">
                    <div class="service-content">
                        <h3>Collection Management</h3>
                        <p>We oversee and manage private collections, organizing all aspects and creating comprehensive catalogues and inventories including photographic records and detailed information about each artwork and its location.</p>
                    </div>
                </div>
                <div class="service-item fade-in">
                    <img src="https://artdegypte.org/wp-content/uploads/2025/08/Residential-Collection-Curation-1024x682.webp" alt="Residential Collection Curation">
                    <div class="service-content">
                        <h3>Residential Collection Curation</h3>
                        <p>In collaboration with various interior design agencies, we provide an extensive curated database of diverse and eclectic artists and artworks. We work together with designers to create a comprehensive and selective portfolio of artworks for each residential & commercial space and specialize in curating jaw-dropping statement pieces that transform room settings.</p>
                    </div>
                </div>
                <div class="service-item fade-in">
                    <img src="https://artdegypte.org/wp-content/uploads/2025/08/Art-Valuation-1024x683.webp" alt="Art Valuation">
                    <div class="service-content">
                        <h3>Art Valuation</h3>
                        <p>In collaboration with prominent auction houses, we develop estimates for the market value of works of art, taking into consideration all financial, aesthetic, and cultural factors. For the first time in history, we have managed to include the Pioneers of Egyptian modern art, Effat and Mohamed Naghi in Christie's annual Modern and Impressionist Auction.</p>
                    </div>
                </div>
                <div class="service-item fade-in">
                    <img src="https://artdegypte.org/wp-content/uploads/2025/08/Heritage-Revival.webp" alt="Heritage Revival">
                    <div class="service-content">
                        <h3>Heritage Revival</h3>
                        <p>Art D'Égypte curates annual exhibitions that show contemporary art in a heritage site, linking Egypt's rich past to our creative present. Art D'Égypte's first exhibition "Eternal Light" occupied the Egyptian Museum in 2017, and was followed by "Nothing Vanishes, Everything Transforms" taking over the Manial Palace in 2018. In 2019, "Reimagined Narratives", the third annual exhibition, was on view at four historic locations along Al-Mu'izz Street and the UNESCO world-heritage site of Historic Cairo. These exhibitions were followed by two iterations of "Forever Is Now", the first contemporary art exhibition at the Pyramids of Giza, both of which have been received with overwhelming acclaim.</p>
                    </div>
                </div>
                <div class="service-item fade-in">
                    <img src="https://artdegypte.org/wp-content/uploads/2025/08/Consulting-1024x682.webp" alt="Consulting">
                    <div class="service-content">
                        <h3>Consulting</h3>
                        <p>At Art D'Égypte, we develop a unique, tailor-made collecting strategy for each client, whether we're helping them build an entire collection or only acquiring a single artwork. As personal consultants, we serve both private and public entities and provide objective unbiased advice, aligning our interests with our international and local art collectors and clients everywhere from Paris, London, and Geneva to Cairo, Riyadh, and beyond. We also consult for commercial spaces, such as hotels and malls, among others, to help with their art acquisitions.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="../../../public/assets/js/home.js"></script>
    <script src="../../../public/assets/js/dark.js"></script>
    <script src="../../../public/assets/js/lo.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Service items fade-in observer
            const serviceObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            // Observe service items
            const serviceItems = document.querySelectorAll('.service-item');
            serviceItems.forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(30px)';
                el.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
                serviceObserver.observe(el);
            });

            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });

        // Exhibition cards hover effect
        const exhibitionCards = document.querySelectorAll('.exhibition-card');
        exhibitionCards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.zIndex = '10';
            });
            card.addEventListener('mouseleave', () => {
                card.style.zIndex = '1';
            });
        });
    </script>
</body>
</html>