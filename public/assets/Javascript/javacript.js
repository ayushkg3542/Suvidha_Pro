////////Time-Zone/////////
const optionsDate = { weekday: 'short', month: 'long', day: 'numeric', timeZone: 'Asia/Kolkata' };

function updateClock() {
  const now = new Date();
  const optionsTime = { hour: 'numeric', minute: 'numeric', second: 'numeric', hour12: false, timeZone: 'Asia/Kolkata' };
  const timeString = now.toLocaleTimeString('en-US', optionsTime);
  document.getElementById('time').textContent = timeString;

  const optionsDate = { weekday: 'short', month: 'long', day: 'numeric', timeZone: 'Asia/Kolkata' };
  const dateString = now.toLocaleDateString('en-US', optionsDate);

  document.getElementById('date').textContent = dateString;
}

// Update the clock every second
setInterval(updateClock, 1000);

// Initial update
updateClock();

  ////////Time-Zone/////////


  ////////Slick-Slider/////////
  $('.slidee').slick({
    slidesToShow: 4,
    slidesToScroll: 1,
    autoplay: false,
    autoplaySpeed: 2000,
    dots: true,
    responsive: [
        {
            breakpoint: 1024, // define the breakpoint for large screens
            settings: {
                slidesToShow: 3,
                slidesToScroll: 1,
                infinite: true,
                dots: true
            }
        },
        {
            breakpoint: 768, // define the breakpoint for medium screens
            settings: {
                slidesToShow: 2,
                slidesToScroll: 1
            }
        },
        {
            breakpoint: 480, // define the breakpoint for small screens
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1
            }
        }
    ]
});


    ////////Slick-Slider/////////
    $('.Legal').slick({
      slidesToShow: 4,
      slidesToScroll: 1,
      autoplay: true,
      autoplaySpeed: 2000,
      dots: true,
      responsive: [
        {
            breakpoint: 1024, // define the breakpoint for large screens
            settings: {
                slidesToShow: 3,
                slidesToScroll: 1,
                infinite: true,
                dots: true
            }
        },
        {
            breakpoint: 768, // define the breakpoint for medium screens
            settings: {
                slidesToShow: 2,
                slidesToScroll: 1
            }
        },
        {
            breakpoint: 480, // define the breakpoint for small screens
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1
            }
        }
    ]
    });

