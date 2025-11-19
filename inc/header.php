<nav class="navbar navbar-expand-lg navbar-light sticky-top navbar-transparent">
    <div class="container">
        <a class="navbar-brand" href="./"><img src="./dist/images/logo.png" class="img-fluid"></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mobile_nav" aria-controls="mobile_nav" aria-expanded="false" aria-label="Toggle navigation">
         <span class="navbar-toggler-icon">
         </span> 
        </button>
        <?php $page = basename($_SERVER['SCRIPT_NAME']); ?>
        <div class="collapse navbar-collapse" id="mobile_nav">
        <ul class="navbar-nav mr-auto mt-2 mt-lg-0 float-md-right">
        </ul>
        
        <ul class="navbar-nav navbar-light">                       
            <!--========-->
            <li class="nav-item"><a class="nav-link <?php if ($page == 'index.php') {
              echo 'm-active';} ?>" href="./">Home</a>
            </li>
            <li class="nav-item"><a class="nav-link" href="index#boatsFleets">Our Boats</a>
            </li>
            <li class="nav-item"><a class="nav-link" href="">Our Yachts</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle <?php if ($page == 'yoga-session.php') {
                  echo 'm-active';
                } ?>" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Wellness Experience
              </a>
              <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                <a class="dropdown-item" href="yoga-session">Yoga + Sound Healing</a>
              </div>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Events
              </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
              <li class="dropdown-submenu"><a class="dropdown-item dropdown-toggle" href="private-events">Private Events</a>
                <!-- <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="#">Private Charters</a></li>
                  <li><a class="dropdown-item" href="#">Anniversaries</a></li>  
                  <li><a class="dropdown-item" href="#">Bachelor Party</a></li>
                  <li><a class="dropdown-item" href="#">Bachelorette Party</a></li> 
                  <li><a class="dropdown-item" href="#">Birthday Party</a></li>
                  <li><a class="dropdown-item" href="#">Graduation Party</a></li> 
                  <li><a class="dropdown-item" href="#">Family Outgoing</a></li>
                  <li><a class="dropdown-item" href="#">Marriage Proposal</a></li>  
                  <li><a class="dropdown-item" href="#">The Wellness Experience</a></li>
                  <li><a class="dropdown-item" href="#">Sunset Cruise</a></li>               
                </ul> -->
              </li>
              <li class="dropdown-submenu"><a class="dropdown-item dropdown-toggle" href="business-events">   Business Events</a>
                <!-- <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="#">Corporate Events</a></li>
                  <li><a class="dropdown-item" href="#">Team Building</a></li>  
                  <li><a class="dropdown-item" href="#">Videography</a></li>                
                </ul> -->
              </li>
            </ul>           
            <li class="nav-item"><a class="nav-link <?php if ($page == 'blog.php') {
                echo 'm-active';} ?>" href="blog">Blog</a>
            </li>
            <li class="nav-item"><a class="nav-link <?php if ($page == 'faq.php') {
                echo 'm-active';} ?>" href="faq">FAQs</a>
            </li> 
            <li class="nav-item"><a class="nav-link <?php if ($page == 'contact.php') {
                echo 'm-active';} ?>" href="contact">Contact Us</a>
             </li> 
            <li class="nav-item navBtn"><a class="nav-link <?php if ($page == 'request-quote.php') {
              echo 'm-active';} ?>" href="request-quote" style="background-color: none;
              border-bottom: none;"><button>Request Quote</button></a>
            </li>
        </ul>
        </div>
    </div>
</nav>

<script src="./dist/my-scr/navScr.js"></script>
<script src="./dist/my-scr/nav-drop.js"></script>
