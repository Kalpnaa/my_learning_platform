document.addEventListener('DOMContentLoaded', function() {
    // Get modal elements
    const loginModal = document.getElementById('loginModal');
    const signupModal = document.getElementById('signupModal');
    const goalsSkillsModal = document.getElementById('goalsSkillsModal'); // New goals/skills modal

    // Get buttons that open the modals
    const loginBtn = document.querySelector('.btn-login'); // From main header (index.php)
    const signupBtn = document.querySelector('.btn-signup'); // From main header (index.php)
    // Button that opens the goals/skills modal on dashboard.php and my_goals.php
    const defineNewGoalBtn = document.querySelector('.define-new-goal-btn'); // Selects any button with this class

    // Get close buttons for all modals
    const closeButtons = document.querySelectorAll('.close-button');

    // Get modal switch links (between login/signup modals)
    const showSignupLink = document.getElementById('showSignup');
    const showLoginLink = document.getElementById('showLogin');

    // Function to open a modal
    function openModal(modal) {
        modal.style.display = 'flex'; // Use flex to center content
        document.body.style.overflow = 'hidden'; // Prevent scrolling on main page
    }

    // Function to close a modal
    function closeModal(modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto'; // Re-enable scrolling
    }

    // Function to pre-fill the goals/skills modal with current data
    function prefillGoalsSkillsModal() {
        const skillsInput = document.getElementById('current-skills');
        const goalsTextarea = document.getElementById('learning-goals');
        const timeCommitmentSelect = document.getElementById('time-commitment');

        // Get data from data-attributes on the body (passed from PHP)
        const dashboardBody = document.body; // Using document.body directly
        const userSkills = dashboardBody.dataset.userSkills || '';
        const userGoals = dashboardBody.dataset.userGoals || '';
        const userTimeCommitment = dashboardBody.dataset.userTimeCommitment || '';

        if (skillsInput) skillsInput.value = userSkills;
        if (goalsTextarea) goalsTextarea.value = userGoals;
        // Convert '1-2 hours / day' back to '1-2_hours_daily' for the select value
        if (timeCommitmentSelect) timeCommitmentSelect.value = userTimeCommitment.replace(/ /g, '_');
    }


    // --- Event Listeners ---

    // Event listeners to open modals from header (on index.php)
    if (loginBtn) {
        loginBtn.addEventListener('click', function(event) {
            event.preventDefault(); // Prevent default link behavior
            closeModal(signupModal); // Ensure signup modal is closed if open
            openModal(loginModal);
        });
    }

    if (signupBtn) {
        signupBtn.addEventListener('click', function(event) {
            event.preventDefault();
            closeModal(loginModal); // Ensure login modal is closed if open
            openModal(signupModal);
        });
    }

    // Event listeners to close modals (for all close buttons)
    closeButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Find the parent modal and close it
            const modalToClose = button.closest('.modal');
            if (modalToClose) {
                closeModal(modalToClose);
            }
        });
    });

    // Event listener to open goals/skills modal from any button with 'define-new-goal-btn' class
    // This now covers the button on dashboard.php and my_goals.php
    if (defineNewGoalBtn) {
        defineNewGoalBtn.addEventListener('click', function(event) {
            event.preventDefault();
            prefillGoalsSkillsModal(); // Prefill before opening
            openModal(goalsSkillsModal);
        });
    }

    // Close modal when clicking outside of the modal content
    window.addEventListener('click', function(event) {
        if (event.target == loginModal) {
            closeModal(loginModal);
        }
        if (event.target == signupModal) {
            closeModal(signupModal);
        }
        if (event.target == goalsSkillsModal) {
            closeModal(goalsSkillsModal);
        }
    });

    // Event listeners for switching between modals (on index.php)
    if (showSignupLink) {
        showSignupLink.addEventListener('click', function(event) {
            event.preventDefault();
            closeModal(loginModal);
            openModal(signupModal);
        });
    }

    if (showLoginLink) {
        showLoginLink.addEventListener('click', function(event) {
            event.preventDefault();
            closeModal(signupModal);
            openModal(loginModal);
        });
    }

    // Handle signup success message after redirect
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('signup_success') && urlParams.get('signup_success') === '1') {
        alert('Signup successful! Please log in with your new account.');
        history.replaceState({}, document.title, window.location.pathname); // Clean the URL
    }
});