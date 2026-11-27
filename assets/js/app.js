document.getElementById('themeToggle')?.addEventListener('click',()=>{document.body.classList.toggle('light');localStorage.setItem('loyalty-theme',document.body.classList.contains('light')?'light':'dark')});
if(localStorage.getItem('loyalty-theme')==='light')document.body.classList.add('light');
