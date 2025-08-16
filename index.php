<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shalim Reza - Portfolio</title>
    <!-- Stylish Font (Example:  Roboto Slab - adjust font-weight for different elements) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* --- Color Palette and Fonts --- */
        :root {
            /*  Extracted from Brittany Chiang's Site (approximate) */
            --bg-dark: #0f172a;
            --bg-light: #1e293b;
            --text-light: #e2e8f0;
            --text-muted: #94a3b8;
            --accent-green: #2dd4bf;
            --border-color: #334155;
            --link-hover: #e2e8f0;
            --highlight-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);  /* Shadow for highlight */
        }

        /* --- General Styles --- */
        body {
            font-family: 'Inter', sans-serif; /* Fallback */
            font-family: 'Roboto Slab', serif; /*  Stylish Font */
            margin: 0;
            background-color: var(--bg-dark);
            color: var(--text-muted);
            line-height: 1.6;
            display: flex;
            min-height: 100vh;
        }

        /* --- Container for Layout (Flexbox) --- */
        .container {
            display: flex;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        /* --- Left Sidebar (Fixed) --- */
        .sidebar {
            width: 50%;
            max-width: 600px;
            padding: 8rem 4rem;
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow-y: auto;
            flex-shrink: 0;
        }

        /* Profile Section */
        .profile-info {
            margin-bottom: 4rem;
        }
        .profile-info h1 {
  font-family: 'Poppins', sans-serif; /* Primary font, sans-serif as fallback */
    font-size: 4rem; /* Adjust size as needed */
    font-weight: 600; /* Bold for the name */
    color: var(--text-light);
    margin: 0;
}

        .profile-info h2 {
            
            font-size: 1.5rem;
            font-weight: 500;
            color: var(--text-muted);
            margin: -.3rem 0 0;
        }

        .profile-info p {
            margin-top: 1rem;
            font-size: 1rem;
            line-height: 1.4;
        }

        /* --- Navigation Links --- */
        .sidebar nav {
            margin-bottom: 4rem;
        }

        .sidebar nav a {
            display: flex;
            align-items: center;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            text-decoration: none;
            color: var(--text-muted);
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .sidebar nav a::before {
            content: '';
            width: 1.5rem;
            height: 1px;
            background-color: var(--text-muted);
            margin-right: 0.5rem;
            transition: all 0.3s ease;
        }

        .sidebar nav a:hover {
            color: var(--text-light);
            transform: translateX(5px);
        }

        .sidebar nav a:hover::before {
            width: 2.5rem;
            background-color: var(--text-light);
        }

        /* Active Navigation Link */
        .sidebar nav a.active {
            color: var(--accent-green);
        }

        .sidebar nav a.active::before {
            width: 2.5rem;
            background-color: var(--accent-green);
        }

        /* --- Social Icons --- */
        .social-icons {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 4rem;
        }

        .social-icon img {
            width: 24px;
            height: 24px;
            filter: grayscale(1);
            transition: filter 0.3s ease;
        }

        .social-icon:hover img {
            filter: none;
        }

        /* --- Content Area (Scrollable) --- */
        .main-content {
            flex-grow: 1;
            padding: 8rem 4rem;
            overflow-y: auto;
            height: 100vh;
        }

        .section {
            margin-bottom: 8rem;
        }

        .section h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-light);
            margin-bottom: 2rem;
        }

        /* --- Experience & Project Styling --- */
        .experience-item,
        .project-item {
            display: flex;
            align-items: center;
            gap: 2rem;
            padding: 1rem;
            border-radius: 5px;
            transition: all 0.3s ease; /* Added all to handle shadow as well*/
           
        }

        .experience-item:hover,
        .project-item:hover {
            background-color: var(--bg-light);
            box-shadow: var(--highlight-shadow); /*  Add the shadow on hover */
            transform: translateY(-2px);   /* slight elevation effect */
        }

        .experience-date,
        .project-dates {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }
        .item-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-light);
        }
        .item-description {
            margin-top: 0.5rem;
            font-size: 0.9rem;
        }

        /* --- Project Image Styling --- */
        .project-image {
            width: 100px;
            height: 100px;
            flex-shrink: 0;
        }

        .project-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 5px;
        }

        /* --- Highlighted Text --- */
        .bold-text {
            color: var(--text-light);
            font-weight: 500;
        }

        /* --- Responsive Design --- */
        @media (max-width: 1024px) {
            .sidebar {
                width: 40%;
                padding: 4rem 2rem;
            }
            .main-content {
                padding: 4rem 2rem;
            }
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                height: auto;
            }
            .sidebar {
                width: 100%;
                max-width: none;
                position: relative;
                height: auto;
                padding: 2rem;
                overflow-y: visible;
                display: block;
            }
            .main-content {
                padding: 2rem;
                height: auto;
                overflow-y: visible;
            }
            .profile-info {
                margin-bottom: 2rem;
            }
            .sidebar nav {
                margin-bottom: 2rem;
            }
            .social-icons {
                margin-top: 2rem;
            }

            .project-item {
                flex-direction: column;
                align-items: flex-start;
            }
            .project-image {
                width: 100%;
                height: auto;
                margin-bottom: 1rem;
            }
            .project-image img {
                width: 100%;
                height: auto;
            }
        }
    </style>
</head>
<body>
    <!-- --- Cursor (Optional) --- -->
    <div class="cursor"></div>
    <script>
        const cursor = document.querySelector(".cursor");

        document.addEventListener("mousemove", e => {
            cursor.style.top = e.clientY + "px";
            cursor.style.left = e.clientX + "px";
        });
    </script>

    <div class="container">
        <!-- --- LEFT SIDEBAR --- -->
        <div class="sidebar">
            <div>
                <div class="profile-info">
                    <h1>Shalim Reza</h1>
                    <h2>Implementation Engineer</h2>
                    <p>Bridging technology with real-world business needs.</p>
                </div>

                <nav>
                    <a href="#about" class="nav-link active">About</a>
                    <a href="#experience" class="nav-link">Experience</a>
                    <a href="#projects" class="nav-link">Projects</a>
                </nav>

                <!-- Social Icons -->
                <div class="social-icons">
                    <a href="https://github.com/theshalim" target="_blank" rel="noopener noreferrer" class="social-icon">
                        <img src="Icons/github-icon.png">
                    </a>
                    <a href="https://www.linkedin.com/in/shalimreza/" target="_blank" rel="noopener noreferrer" class="social-icon">
                        <img src="Icons/linkedin-icon.png">
                    </a>
                     <a href="https://www.facebook.com/beshalim01/" target="_blank" rel="noopener noreferrer" class="social-icon">
                        <img src="Icons/facebook-icon.png">
                    </a>
                </div>
            </div>
        </div>

        <!-- --- RIGHT CONTENT --- -->
        <div class="main-content">
            <section id="about" class="section">
                <h3>About</h3>
                <p>I'm a developer passionate about crafting accessible, pixel-perfect user interfaces that blend thoughtful design with robust engineering. My favorite work lies at the intersection of design and development, creating experiences that not only look great but are meticulously built for performance and usability.</p>
                <p>Currently, I'm a Senior Front-End Engineer at <span class="bold-text">Klaviyo</span>, specializing in accessibility. I contribute to the creation and maintenance of UI components that power Klaviyo's frontend, ensuring our platform meets web accessibility standards and best practices to deliver an inclusive user experience.</p>
                <p>In the past, I've had the opportunity to develop software across a variety of settings — from <span class="bold-text">advertising agencies</span> and <span class="bold-text">large corporations</span> to <span class="bold-text">start-ups</span> and <span class="bold-text">small digital product studios</span>. Additionally, I also released a <span class="bold-text">comprehensive video course</span> a few years ago, guiding learners through building a web app with the Spotify API.</p>
            </section>

            <section id="experience" class="section">
                <h3>Experience</h3>
                <!-- Example Experience Item -->
                <div class="experience-item">
                    <div class="experience-date">2024 — PRESENT</div>
                    <div class="item-details">
                        <div class="item-title">Senior Frontend Engineer, Accessibility · <span class="bold-text">Klaviyo</span></div>
                        <p class="item-description">Build and maintain critical components used to construct Klaviyo’s frontend, specializing in accessibility and performance improvements.</p>
                    </div>
                </div>
                <div class="experience-item">
                    <div class="experience-date">2024 — PRESENT</div>
                    <div class="item-details">
                        <div class="item-title">Senior Frontend Engineer, Accessibility · <span class="bold-text">Klaviyo</span></div>
                        <p class="item-description">Build and maintain critical components used to construct Klaviyo’s frontend, specializing in accessibility and performance improvements.</p>
                    </div>
                </div>

                 <div class="experience-item">
                    <div class="experience-date">2024 — PRESENT</div>
                    <div class="item-details">
                        <div class="item-title">Senior Frontend Engineer, Accessibility · <span class="bold-text">Klaviyo</span></div>
                        <p class="item-description">Build and maintain critical components used to construct Klaviyo’s frontend, specializing in accessibility and performance improvements.</p>
                    </div>
                </div>
                <!-- Add more experience items here -->
            </section>

            <section id="projects" class="section">
                <h3>Projects</h3>
                 <!-- Example Project Item -->
                <div class="project-item">
                    <div class="project-image">
                        <img src="your-image.jpg" alt="Project Image">
                    </div>
                    <div class="item-details">
                        <div class="item-title">Project Name · <span class="bold-text">Project Title</span></div>
                        <p class="item-description">Description of the project, detailing technologies used and outcomes. Link to the project here.</p>
                    </div>
                </div>
                <!-- Add more project items here -->
            </section>
        </div>
    </div>

    <!-- JavaScript for Scroll Highlighting -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sections = document.querySelectorAll('.section');
            const navLinks = document.querySelectorAll('.nav-link');

            // Use IntersectionObserver for better performance than scroll event
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.5
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    const sectionId = entry.target.getAttribute('id');
                    const correspondingLink = document.querySelector(`.nav-link[href="#${sectionId}"]`);

                    if (entry.isIntersecting) {
                        navLinks.forEach(link => link.classList.remove('active'));
                        if (correspondingLink) {
                            correspondingLink.classList.add('active');
                        }
                    }
                });
            }, observerOptions);

            sections.forEach(section => {
                observer.observe(section);
            });
        });
    </script>
</body>
</html>