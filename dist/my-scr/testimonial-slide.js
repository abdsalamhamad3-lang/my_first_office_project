class InfiniteCarousel {
  constructor(containerSelector) {
    // Initialize elements
    this.wrapper = document.querySelector(containerSelector);
    this.carousel = this.wrapper.querySelector(".carousel");
    this.cards = Array.from(this.carousel.querySelectorAll(".card"));
    this.arrowBtns = this.wrapper.querySelectorAll("i");
    
    // State variables
    this.isDragging = false;
    this.isAutoPlay = true;
    this.startX = 0;
    this.startScrollLeft = 0;
    this.timeoutId = null;
    this.cardWidth = this.cards[0]?.offsetWidth || 0;
    this.cardsPerView = this.calculateCardsPerView();
    
    // Initialize carousel
    this.setupCarousel();
    this.addEventListeners();
    this.autoPlay();
    
    // Handle responsive changes
    window.addEventListener("resize", this.handleResize.bind(this));
  }

  calculateCardsPerView() {
    return Math.round(this.carousel.offsetWidth / this.cardWidth);
  }

  setupCarousel() {
    if (this.cards.length === 0) return;
    
    // Clone cards for infinite effect
    this.cards.slice(-this.cardsPerView).reverse().forEach(card => {
      this.carousel.insertAdjacentHTML("afterbegin", card.outerHTML);
    });

    this.cards.slice(0, this.cardsPerView).forEach(card => {
      this.carousel.insertAdjacentHTML("beforeend", card.outerHTML);
    });

    // Reset scroll position without animation
    this.carousel.classList.add("no-transition");
    this.carousel.scrollLeft = this.carousel.offsetWidth;
    this.carousel.classList.remove("no-transition");
  }

  handleResize() {
    this.cardWidth = this.cards[0].offsetWidth;
    this.cardsPerView = this.calculateCardsPerView();
    clearTimeout(this.timeoutId);
    this.autoPlay();
  }

  addEventListeners() {
    // Arrow buttons
    this.arrowBtns.forEach(btn => {
      btn.addEventListener("click", () => {
        this.carousel.scrollLeft += btn.id === "left" ? -this.cardWidth : this.cardWidth;
      });
    });

    // Mouse events
    this.carousel.addEventListener("mousedown", this.dragStart.bind(this));
    this.carousel.addEventListener("mousemove", this.dragging.bind(this));
    document.addEventListener("mouseup", this.dragStop.bind(this));

    // Touch events for mobile
    this.carousel.addEventListener("touchstart", this.dragStart.bind(this));
    this.carousel.addEventListener("touchmove", this.dragging.bind(this));
    document.addEventListener("touchend", this.dragStop.bind(this));

    // Auto-play controls
    this.carousel.addEventListener("scroll", this.infiniteScroll.bind(this));
    this.wrapper.addEventListener("mouseenter", () => clearTimeout(this.timeoutId));
    this.wrapper.addEventListener("mouseleave", this.autoPlay.bind(this));
  }

  dragStart(e) {
    this.isDragging = true;
    this.carousel.classList.add("dragging");
    this.startX = e.pageX || e.touches[0].pageX;
    this.startScrollLeft = this.carousel.scrollLeft;
  }

  dragging(e) {
    if (!this.isDragging) return;
    const x = e.pageX || e.touches[0].pageX;
    this.carousel.scrollLeft = this.startScrollLeft - (x - this.startX);
  }

  dragStop() {
    this.isDragging = false;
    this.carousel.classList.remove("dragging");
  }

  infiniteScroll() {
    if (this.carousel.scrollLeft === 0) {
      this.carousel.classList.add("no-transition");
      this.carousel.scrollLeft = this.carousel.scrollWidth - (2 * this.carousel.offsetWidth);
      this.carousel.classList.remove("no-transition");
    } 
    else if (Math.ceil(this.carousel.scrollLeft) === this.carousel.scrollWidth - this.carousel.offsetWidth) {
      this.carousel.classList.add("no-transition");
      this.carousel.scrollLeft = this.carousel.offsetWidth;
      this.carousel.classList.remove("no-transition");
    }

    clearTimeout(this.timeoutId);
    if (!this.wrapper.matches(":hover")) this.autoPlay();
  }

  autoPlay() {
    if (window.innerWidth < 800 || !this.isAutoPlay) return;
    this.timeoutId = setTimeout(() => {
      this.carousel.scrollLeft += this.cardWidth;
    }, 2500);
  }
}

// Initialize carousel
document.addEventListener("DOMContentLoaded", () => {
  new InfiniteCarousel(".wrapper2");
});