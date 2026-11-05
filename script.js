// 1. Тіркелу формасын тексеру

const registerForm = document.querySelector("#registerForm");

if (registerForm) {
    registerForm.addEventListener("submit", function(event) {

        event.preventDefault();

        const password = document.querySelector("#password").value;
        const confirmPassword = document.querySelector("#confirmPassword").value;

        const message = document.querySelector("#registerMessage");

        if (password !== confirmPassword) {
            message.textContent = "Құпиясөздер бірдей емес!";
            message.style.color = "red";
        } else {
            message.textContent = "Форма дұрыс толтырылды! Тіркелу жүйесі келесі кезеңде қосылады.";
            message.style.color = "green";
        }

    });
}


// 2. Кіру формасын тексеру

const loginForm = document.querySelector("#loginForm");

if (loginForm) {
    loginForm.addEventListener("submit", function(event) {

        event.preventDefault();

        const email = document.querySelector("#loginEmail").value;
        const password = document.querySelector("#loginPassword").value;

        if (email !== "" && password !== "") {
            window.location.href = "dashboard.php";
        }

    });
}


// 3. Дағдыларды іздеу

const skillSearch = document.querySelector("#skillSearch");

if (skillSearch) {
    skillSearch.addEventListener("input", function() {

        const searchText = skillSearch.value.toLowerCase();

        const skills = document.querySelectorAll(".skill");

        skills.forEach(function(skill) {

            const skillName = skill.textContent.toLowerCase();

            if (skillName.includes(searchText)) {
                skill.style.display = "inline-block";
            } else {
                skill.style.display = "none";
            }

        });

    });
}