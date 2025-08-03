document.addEventListener('DOMContentLoaded',()=>{
  

    scrollToTopSmooth();

    const nav = document.querySelector('#hd .menu'); // 또는 .menu
 

    const navTop = nav.getBoundingClientRect().top + window.scrollY;
    console.log(nav, navTop) // 166 수치가 콘솔에 찍힘힘

    //  window.addEventListener('scroll', function () {
    //     navTop = nav.getBoundingClientRect().top +body.scrollY; // 스크롤 시마다 새로 계산
    //     console.log('스크롤 이벤트 발생 이 메세지 조차 출력이 안된다고고');
    //     // 스크롤할때마다 실행되어야 한느데 안된다고고

    //     // if (window.scrollY >= navTop) {
    //     //     nav.classList.add('fixed-top');
    //     // } else {
    //     //     nav.classList.remove('fixed-top');
    //     // }
    // });

    
});

function scrollToTopSmooth() {
    // 모든 a[href="#top"] 선택
    const topLinks = document.querySelectorAll('a[href="#top"]');

    topLinks.forEach(link => {
      link.addEventListener('click', function (event) {
        event.preventDefault(); // 기본 점프 동작 막기
        document.body.scrollTo({
            top: 0,
            behavior: 'smooth'
            });
       
      });
    });
  }