/* --- 1. SETUP VARIABLES (Easier to theme) --- */
:root {
  --bg-color: #f8fafc;
  --nav-bg: #ebe1be;
  --border-brown: #5a4a2f;
  --btn-bg: #c4b294;
  --btn-hover: #a88d5e;
  --text-dark: #3b2f1a;
  --font-main: 'Andy Bold', Arial, sans-serif;
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: var(--font-main);
  background-color: var(--bg-color);
  font-size: 1.3em;
}

/* --- 2. GLOBAL BUTTON STYLE (Replaces repetitve code) --- */
/* Apply this class to Login, Logout, and Search buttons */
.terraria-btn {
  background-color: var(--btn-bg);
  border: 2px solid var(--border-brown);
  border-radius: 4px;
  color: var(--text-dark);
  
  font-family: inherit;
  font-weight: bold;
  font-size: 0.7em;
  
  cursor: pointer;
  padding: 6px 12px;
  height: fit-content;
  text-decoration: none; /* For link buttons like Login */
  display: inline-flex;
  align-items: center;
  justify-content: center;
  transition: background-color 0.2s; /* Smooth hover effect */
}

.terraria-btn:hover {
  background-color: var(--btn-hover);
}

/* --- 3. NAVIGATION (Keep your Grid logic, it's good!) --- */
nav {
  background-color: var(--nav-bg);
  display: grid;
  /* This ensures the center links are ALWAYS dead center */
  grid-template-columns: 1fr auto 1fr; 
  align-items: center;
  padding: 10px 5%; /* Adjusted padding for better fit */
  border-bottom: 4px solid var(--border-brown); /* Optional: Adds a nice separation */
}

/* Left Section */
.nav-left {
  justify-self: start;
  display: flex;
  align-items: center;
  gap: 15px;
}

.player-icon {
  transform: scaleX(-1);
  width: 32px; /* Enforce size so it doesn't break layout */
}

.user-info {
  display: flex;
  flex-direction: column;
  line-height: 1.1;
}

/* Center Section */
.nav-center {
  justify-self: center;
}

.nav-links {
  list-style: none;
  display: flex;
  align-items: center;
  gap: 20px;
}

.nav-item a {        
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 8px 16px;   
  text-decoration: none;
  color: black;
  border-radius: 8px;
  min-width: 70px;
  transition: background-color 0.2s;
}

.nav-item a:hover {
  background-color: #b2b273;
}

/* Right Section */
.nav-right {
  justify-self: end;
  display: flex;
  align-items: center;
}

.search-bar {
  width: 180px;
  height: 32px;
  padding: 4px 28px 4px 10px; 
  background-color: var(--btn-bg); 
  border: 2px solid var(--border-brown);
  border-radius: 6px;
  font-family: inherit;
  font-size: 0.65em;
  color: var(--text-dark);
}

/* Accessibility Fix: Never just remove outline without replacement */
.search-bar:focus {
  outline: none;
  border-color: #000; /* Darker border when typing */
  background-color: #fff; /* Lighter background when typing */
}

.search-bar::placeholder {
  color: var(--text-dark);
  opacity: 0.6;
}

/* --- 4. RESPONSIVENESS (Crucial Addition) --- */
/* When screen is smaller than 768px (Tablets/Phones) */
@media (max-width: 900px) {
  nav {
    display: flex;
    flex-direction: column; /* Stack everything vertically */
    gap: 15px;
    padding: 15px;
  }
  
  .nav-links {
    gap: 10px;
    flex-wrap: wrap; /* Allow links to wrap to next line if needed */
    justify-content: center;
  }
}