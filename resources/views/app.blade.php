<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>xpertBot</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    @vite('resources/scss/style.scss')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="bg-white w-full h-full">
    <!-- header -->
    <header>
        <!-- logo -->
        <div class="header-logo">
            <a href="#home">
                <img src="{{ asset('images/logo.png') }}" alt="logo" class="w-20">
            </a>
        </div>
        <!-- menu left -->
        <ul class="header-menu-left">
            <li><a href="#home">Home</a></li>
            <li><a href="#about-us">About Us</a></li>
            <li><a href="#pricing">Pricing</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <!-- menu right -->
        <ul class="header-menu-right">
            <li><a class="btn btn-white" href="#watch-demo">
                    <i class="fa-solid fa-camera-rotate"></i>
                    Watch demo
                </a></li>
            <li><a class="btn btn-blue" href="#subscribe">Subscribe</a></li>
        </ul>
    </header>

    <!-- main -->
    <section class="carousel">
        <div class="wrapper-text">
            <div class="text-carousel">
                <h1 class="mb-5">Transform Customer Interaction with <span class="text-green">AI</span> and <span
                        class="text-green">3D Menus</span></h1>
                <div class="flex gap-4">
                    <button class="btn btn-white">
                        <i class="fa-solid fa-camera-rotate"></i>
                        Get started
                    </button>
                    <button class="btn btn-blue">Watch demo</button>
                </div>
            </div>
        </div>
        <div class="carousel-image">
            <img src="{{asset('images/carousel.png')}}" alt="carousel">
        </div>
    </section>


    <!--  -->
    <section class="container mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 items-center justify-around my-10">
            <div class="flex justify-center items-center">
                <img src="{{ asset('images/why-xpertbot.png') }}" alt="why-xpertbot" class="h-96">
            </div>
            <div class="flex flex-col gap-y-2 text-justify pr-56">
                <h2 class="main-title">Solution Overview</h2>
                <p class="main-paragraph">Our solution revolutionizes customer interaction by integrating intelligent
                    bots
                    and
                    interactive 3D menus</p>
                <p class="second-paragraph">
                    Powered by advanced artificial intelligence, our bots provide seamless, automated responses to
                    customer
                    inquiries, manage orders, and enhance user experience. The 3D menus offer an immersive visualization
                    of
                    products, making it ideal for restaurants and other service-based businesses.
                </p>
            </div>
        </div>

    </section>
    <!--  -->
    <section class="container mx-auto">
        <div class="flex flex-col items-center justify-center my-10">
            <div class="flex flex-col justify-center items-center gap-5 mb-5">
                <h1 class="main-title">Key Features</h1>
                <p class="main-paragraph">Explore the innovative features that make our solution stand out</p>
            </div>
            <div class="card-feature-container">
                <!-- card 1 -->
                <div class="card-feature">
                    <div class="card-header">
                        <img src="{{ asset('images/ai_integration.png') }}" alt="3d-menus">
                    </div>
                    <div class="card-body">
                        <h1 class="card-title">AI Integration</h1>
                        <p class="card-paragraph">Our bots are powered by advanced AI, capable of understanding customer
                            needs
                            in real-time and
                            providing
                            accurate responses.</p>
                    </div>
                </div>
                <!-- card 2 -->
                <div class="card-feature">
                    <div class="card-header">
                        <img src="{{ asset('images/interactive_3d.png') }}" alt="3d-menus">
                    </div>
                    <div class="card-body">
                        <h1 class="card-title">Interactive 3D Menus</h1>
                        <p class="card-paragraph">Our bots are powered by advanced AI, capable of understanding customer
                            needs
                            in real-time and
                            providing
                            accurate responses.</p>
                    </div>
                </div>
                <!-- card 3 -->
                <div class="card-feature">
                    <div class="card-header">
                        <img src="{{ asset('images/ARROW.png') }}" alt="3d-menus">
                    </div>
                    <div class="card-body">
                        <h1 class="card-title">Full Customization</h1>
                        <p class="card-paragraph">Each bot can be customized to meet the specific needs of your
                            business,
                            offering tailored responses for every interaction.</p>
                    </div>
                </div>
                <!-- card 4 -->
                <div class="card-feature">
                    <div class="card-header">
                        <img src="{{ asset('images/multilanguage.png') }}" alt="3d-menus">
                    </div>
                    <div class="card-body">
                        <h1 class="card-title">Multilingual Support</h1>
                        <p class="card-paragraph">Our bots can communicate with your customers in multiple languages,
                            enabling a global reach for your business.</p>
                    </div>
                </div>
                <!-- card 5 -->
                <div class="card-feature">
                    <div class="card-header">
                        <img src="{{ asset('images/TERMINAL.png') }}" alt="3d-menus">
                    </div>
                    <div class="card-body">
                        <h1 class="card-title">Order and Payment Management</h1>
                        <p class="card-paragraph">
                            Bots can handle orders and payments directly through the platform, simplifying the process
                            for
                            both businesses and customers.
                        </p>
                    </div>
                </div>
                <!-- card 6 -->
                <div class="card-arrow">
                    <img src="{{asset('/images/multiple-arrow.png')}}" alt="">
                    <button class="btn btn-bluelight">Watch demo</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us ? -->
    <div class="container mx-auto">
        <section class="section-wcu">
            <div class="card-wrapper">
                <div class="flex flex-col items-start mb-5">
                    <h1 class="main-title">Why Choose Us ?</h1>
                    <p class="main-paragraph">Choose a cutting-edge solution with personalized service</p>
                </div>
            </div>
            <!-- card 1 -->
            <div class="card-wrapper">
                <div class="card-wcu">
                    <img src="{{ asset('images/technology.png') }}" alt="3d-menus">
                    <div class="card-body">
                        <h1>Cutting-edge technology</h1>
                        <p>Powered by artificial intelligence and interactive 3D menus.</p>
                    </div>
                </div>
            </div>
            <!-- card 2 -->
            <div class="card-wrapper">
                <div class="card-wcu">
                    <img src="{{ asset('images/dedicated.png') }}" alt="3d-menus">
                    <div class="card-body">
                        <h1>Dedicated support</h1>
                        <p>Full customer support with personalized solutions for each business.</p>
                    </div>
                </div>
            </div>
            <!-- card 3 -->
            <div class="card-wrapper">
                <div class="card-wcu">
                    <img src="{{ asset('images/scalability.png') }}" alt="3d-menus">
                    <div class="card-body">
                        <h1>Scalability</h1>
                        <p>Plans that grow with your business, depending on your interaction and storage needs.</p>
                    </div>
                </div>
            </div>
            <!-- card 4 -->
            <div class="card-wrapper">
                <div class="card-wcu">
                    <img src="{{ asset('images/immersive-user-experience.png') }}" alt="3d-menus">
                    <div class="card-body">
                        <h1>Immersive user experience</h1>
                        <p>Solutions that enhance the interaction between customers and products.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- How It Works ? -->
    <section class="section-hiw">
        <div class="flex flex-col justify-start">
            <h1 class="main-title">How It Works ?</h1>
            <p class="main-paragraph">Simple 3-step process</p>
        </div>
        <div class="step-container">
            <div class="step-separator">
                <img src="{{asset('images/trait-vert.png')}}" alt="">
            </div>
            <!-- step 1 -->
            <div class="step step-1">
                <div class="step-header">
                    <img src="{{ asset('images/groupe1.png') }}" alt="3d-menus">
                </div>
                <div class="step-body">
                    <h1 class="step-title">Subscribe to a plan</h1>
                    <p class="step-paragraph">Choose the plan that best suits your needs.</p>
                </div>
            </div>
            <!-- step 2 -->
            <div class="step step-2">
                <div class="step-header">
                    <img src="{{ asset('images/groupe2.png') }}" alt="3d-menus">
                </div>
                <div class="step-body">
                    <h1 class="step-title">Configure your bot</h1>
                    <p class="step-paragraph">Customize your bot based on your industry and requirements.</p>
                </div>
            </div>
            <!-- step 3 -->
            <div class="step step-3">
                <div class="step-header">
                    <img src="{{ asset('images/groupe3.png') }}" alt="3d-menus">
                </div>
                <div class="step-body">
                    <h1 class="step-title">Let the bot work for you</h1>
                    <p class="step-paragraph">Your bot will handle customer interactions, orders, and more.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- pricings -->
    <x-pricing></x-pricing>

    <!-- faq -->
    <x-faq></x-faq>

    <!-- contact form -->
    <x-contact></x-contact>

    <!-- footer -->
    <x-footer></x-footer>

</body>

</html>