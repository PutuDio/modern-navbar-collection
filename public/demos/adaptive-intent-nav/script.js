const intentForm = document.querySelector(".intent-form");
const intentInput = document.querySelector("#intent-input");
const responseText = document.querySelector("#response-text");
const intentCode = document.querySelector("#intent-code");
const navLinks = document.querySelector(".nav-links");

const intentModes = [
  {
    keys: ["hire", "contact", "talk", "team", "call"],
    mode: "CONTACT / CONNECT",
    links: ["Contact", "Availability", "About"],
    response: "The fastest route is <strong>a conversation</strong>.",
  },
  {
    keys: ["work", "project", "portfolio", "design", "case study"],
    mode: "WORK / EXPLORE",
    links: ["Selected work", "Case studies", "About"],
    response: "Start with the <strong>selected work</strong>.",
  },
  {
    keys: ["price", "pricing", "cost", "budget", "service"],
    mode: "SERVICES / PLAN",
    links: ["Services", "Pricing", "Contact"],
    response: "Compare <strong>services and pricing</strong>.",
  },
  {
    keys: ["learn", "read", "guide", "story", "journal"],
    mode: "JOURNAL / LEARN",
    links: ["Journal", "Guides", "Studio"],
    response: "Take a look through the <strong>journal and guides</strong>.",
  },
];

function renderLinks(labels) {
  navLinks.replaceChildren();
  labels.forEach((label, index) => {
    const button = document.createElement("button");
    button.type = "button";
    button.className = `nav-link${index === 0 ? " active" : ""}`;
    button.textContent = label;
    button.setAttribute("aria-pressed", String(index === 0));
    button.addEventListener("click", () => {
      navLinks.querySelectorAll(".nav-link").forEach((link) => {
        const selected = link === button;
        link.classList.toggle("active", selected);
        link.setAttribute("aria-pressed", String(selected));
      });
      responseText.innerHTML = `Next step: <strong>${label.toLowerCase()}</strong>.`;
    });
    navLinks.append(button);
  });
}

function adaptToIntent(value) {
  const query = value.trim().toLowerCase();
  const match = intentModes.find((mode) => mode.keys.some((key) => query.includes(key)));
  const mode = match ?? {
    mode: query ? "DISCOVER / SUGGEST" : "MODE / DISCOVER",
    links: ["Discover", "Projects", "Studio"],
    response: query
      ? "Start with <strong>Discover</strong>, then follow what feels relevant."
      : "A good place to begin: <strong>explore the work</strong>.",
  };

  intentCode.textContent = mode.mode;
  responseText.innerHTML = mode.response;
  renderLinks(mode.links);
}

intentForm.addEventListener("submit", (event) => {
  event.preventDefault();
  adaptToIntent(intentInput.value);
});

document.querySelectorAll("[data-prompt]").forEach((button) => {
  button.addEventListener("click", () => {
    intentInput.value = button.dataset.prompt ?? "";
    adaptToIntent(intentInput.value);
  });
});

intentInput.addEventListener("input", () => {
  if (!intentInput.value.trim()) adaptToIntent("");
});