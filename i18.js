// assets/js/i18n.js

const translations = {
  en: {
    dashboard: "Dashboard",
    mycourses: "My Courses",
    assignments: "Assignments",
    grades: "Grades",
    calendar: "Calendar",
    messages: "Messages",
    settings: "Settings",
    language: "Language",
    theme: "Theme",
    dark: "Dark Mode",
    light: "Light Mode",
    name: "Name",
    email: "Email",
    password: "Password",
    save: "Save Changes",
    logout: "Log Out",
    notifications: "Notifications",
    email_notifications: "Email Notifications",
    push_notifications: "Push Notifications",
    sms_notifications: "SMS Notifications",
    privacy: "Privacy",
    show_profile: "Show profile to others",
    share_activity: "Share activity data",
    danger_zone: "Danger Zone",
    delete_account: "Delete Account"
  },
  al: {
    dashboard: "Pult",
    mycourses: "Kursimet e mia",
    assignments: "Detyrat",
    grades: "Notat",
    calendar: "Kalendari",
    messages: "Mesazhet",
    settings: "Cilësimet",
    language: "Gjuha",
    theme: "Tema",
    dark: "Modalitet i errët",
    light: "Modalitet i ndritshëm",
    name: "Emri",
    email: "Email",
    password: "Fjalëkalimi",
    save: "Ruaj Ndryshimet",
    logout: "Shkyçu",
    notifications: "Njoftimet",
    email_notifications: "Njoftime email",
    push_notifications: "Njoftime push",
    sms_notifications: "Njoftime SMS",
    privacy: "Privatësia",
    show_profile: "Trego profilin te të tjerët",
    share_activity: "Shpërndaj aktivitetin",
    danger_zone: "Zona e rrezikut",
    delete_account: "Fshi llogarinë"
  }
};

// Set current language
let currentLang = localStorage.getItem("lang") || "en";

// Translate all elements with data-i18n
function translatePage() {
  const elements = document.querySelectorAll("[data-i18n]");
  elements.forEach(el => {
    const key = el.getAttribute("data-i18n");
    if(translations[currentLang][key]) {
      el.textContent = translations[currentLang][key];
    }
  });
}

// Change language dynamically
function setLanguage(lang) {
  currentLang = lang;
  localStorage.setItem("lang", lang);
  translatePage();
}

// Run on page load
document.addEventListener("DOMContentLoaded", () => {
  translatePage();
});
