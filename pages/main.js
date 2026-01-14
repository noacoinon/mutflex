let hiddenVignettesAfter = [];
let hiddenVignettesBefore = [];

function nextPoster() {
    if (hiddenVignettesAfter.length > 0) {
        let main_page = document.getElementById('main-page');
        let visibleVignettes = main_page.querySelectorAll("form");
        
        let removed = visibleVignettes[0];
        main_page.removeChild(removed);
        hiddenVignettesBefore.push(removed);

        let toShow = hiddenVignettesAfter.shift();
        main_page.insertBefore(toShow, main_page.lastElementChild);
    }
}

function beforePoster() {
    if (hiddenVignettesBefore.length > 0) {
        let main_page = document.getElementById('main-page');
        let visibleVignettes = main_page.querySelectorAll("form");

        let removed = visibleVignettes[visibleVignettes.length - 1];
        main_page.removeChild(removed);
        hiddenVignettesAfter.unshift(removed);

        let toShow = hiddenVignettesBefore.pop();
        main_page.insertBefore(toShow, visibleVignettes[0]);
    }
}

document.addEventListener('DOMContentLoaded', function(){
    let container = document.getElementById('main-page');
    let vignettes = container.querySelectorAll("form");

    console.log(vignettes);

    vignettes.forEach((form, index) => {
    if (index >= 4) {
      hiddenVignettesAfter.push(form);
      form.remove();
    }
  });

}
)