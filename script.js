const tours = [
    {
        slug: "addis-city-highlights",
        title: "Addis City Highlights",
        location: "Addis Ababa",
        image: "p5.jpg",
        price: "From $65",
        duration: "1 day",
        group: "Private or small group",
        category: "city",
        summary: "A smooth first-day tour covering the city center, museums, viewpoints, and local culture.",
        description: "See the essential Addis Ababa landmarks with a local guide who keeps the day flexible. This tour balances history, city views, food stops, and time for photos without feeling rushed.",
        highlights: ["National Museum and Lucy exhibit", "Entoto viewpoint and city panorama", "Coffee stop with local recommendations", "Flexible pickup and drop-off in Addis Ababa"]
    },
    {
        slug: "entoto-culture-viewpoint",
        title: "Entoto Culture and Viewpoint",
        location: "Entoto, Addis Ababa",
        image: "p12.jpg",
        price: "From $55",
        duration: "Half day",
        group: "Private tour",
        category: "nature-parks",
        summary: "A relaxed mountain escape with views, fresh air, heritage stops, and local stories.",
        description: "Head above the city to explore Entoto's cultural sites and forested viewpoints. It is ideal for travelers who want a shorter tour with strong scenery and history.",
        highlights: ["Entoto mountain viewpoints", "Historic church and palace area", "Easy pace for families and couples", "Optional coffee or lunch stop"]
    },
    {
        slug: "coffee-market-walk",
        title: "Coffee and Market Walk",
        location: "Addis Ababa",
        image: "p10.jpg",
        price: "From $45",
        duration: "4 hours",
        group: "Small group",
        category: "coffee-culture",
        summary: "Taste Ethiopian coffee culture and explore lively market streets with a local guide.",
        description: "This walking tour is built for travelers who want the everyday energy of Addis Ababa. Visit coffee stops, learn market etiquette, and discover local flavors with a guide beside you.",
        highlights: ["Traditional coffee experience", "Guided market walk", "Local snack recommendations", "Great for first-time visitors"]
    },
    {
        slug: "unity-park-palace-quarter",
        title: "Unity Park and Palace Quarter",
        location: "Addis Ababa",
        image: "p3.jpg",
        price: "From $70",
        duration: "1 day",
        group: "Private tour",
        category: "museums-history",
        summary: "A heritage-focused day around modern landmarks, palace history, and city viewpoints.",
        description: "Explore central Addis with a focus on national heritage, public spaces, and stories that connect old and modern Ethiopia. The route can be adjusted around opening hours and traveler interests.",
        highlights: ["Unity Park area", "Historic city landmarks", "Comfortable private transport", "Flexible timing for photos and breaks"]
    },
    {
        slug: "debre-libanos-day-trip",
        title: "Debre Libanos Day Trip",
        location: "North of Addis Ababa",
        image: "p21.jpg",
        price: "From $120",
        duration: "Full day",
        group: "Private tour",
        category: "private",
        summary: "A scenic day trip from Addis with monastery history, dramatic landscapes, and viewpoints.",
        description: "Leave Addis for a full-day route combining Ethiopian Orthodox heritage, countryside scenery, and memorable viewpoints. This is a strong choice when you want a deeper day outside the capital.",
        highlights: ["Debre Libanos monastery area", "Countryside drive from Addis", "Scenic gorge viewpoints", "Private vehicle and guide"]
    },
    {
        slug: "wenchi-crater-lake",
        title: "Wenchi Crater Lake Escape",
        location: "Wenchi",
        image: "p7.jpg",
        price: "From $145",
        duration: "Full day",
        group: "Private tour",
        category: "nature-parks",
        summary: "A nature-forward day with crater lake scenery, fresh air, and optional gentle activity.",
        description: "Wenchi is a refreshing escape for travelers who want landscapes outside Addis. The day can include viewpoints, local transport around the lake area, and a calm pace for photos.",
        highlights: ["Crater lake viewpoints", "Nature and countryside scenery", "Optional light activity", "Best for private groups"]
    }
];

const phoneNumber = "251911223344";

function isNestedPage() {
    return window.location.pathname.toLowerCase().includes("/html/");
}

function htmlPrefix() {
    return isNestedPage() ? "" : "html/";
}

function photoPrefix() {
    return isNestedPage() ? "../photo/" : "photo/";
}

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, (character) => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[character]);
}

function whatsappLink(tour) {
    const tourText = tour ? ` I would like to book ${tour.title}.` : " I would like to book an Addis Ababa tour.";
    return `https://wa.me/${phoneNumber}?text=${encodeURIComponent(`Hello Ethio Tour,${tourText}`)}`;
}

function renderTourCards() {
    const params = new URLSearchParams(window.location.search);
    const requestedCategory = (params.get("category") || "").toLowerCase().trim();

    document.querySelectorAll("[data-tour-grid]").forEach((grid) => {
        const limit = Number(grid.dataset.limit) || tours.length;
        const filtered = requestedCategory
            ? tours.filter((tour) => String(tour.category || "").toLowerCase() === requestedCategory)
            : tours;
        const items = filtered.slice(0, limit);

        grid.innerHTML = items.map((tour) => {
            const detailUrl = `${htmlPrefix()}tour-detail.html?tour=${encodeURIComponent(tour.slug)}`;
            const bookingUrl = `${htmlPrefix()}booking.html?tour=${encodeURIComponent(tour.slug)}`;

            return `
                <article class="tour-card reveal">
                    <a href="${detailUrl}" aria-label="View ${escapeHtml(tour.title)} details">
                        <img class="tour-card__media" src="${photoPrefix()}${escapeHtml(tour.image)}" alt="${escapeHtml(tour.title)}" loading="lazy">
                    </a>
                    <div class="tour-card__body">
                        <div class="tour-meta">
                            <span>${escapeHtml(tour.duration)}</span>
                            <span class="tour-price">${escapeHtml(tour.price)}</span>
                        </div>
                        <h3>${escapeHtml(tour.title)}</h3>
                        <p>${escapeHtml(tour.summary)}</p>
                        <div class="card-actions">
                            <a class="btn btn--secondary btn--small" href="${bookingUrl}">Book Now</a>
                            <a class="btn btn--outline btn--small" href="${detailUrl}">Details</a>
                        </div>
                    </div>
                </article>
            `;
        }).join("");
    });
}

function renderTourDetail() {
    const detailRoot = document.querySelector("[data-tour-detail]");
    if (!detailRoot) {
        return;
    }

    const params = new URLSearchParams(window.location.search);
    const requestedSlug = params.get("tour");
    const tour = tours.find((item) => item.slug === requestedSlug) || tours[0];

    const title = document.getElementById("detailTitle");
    const location = document.getElementById("detailLocation");
    const summary = document.getElementById("detailSummary");
    const duration = document.getElementById("detailDuration");
    const price = document.getElementById("detailPrice");
    const group = document.getElementById("detailGroup");
    const image = document.getElementById("detailImage");
    const description = document.getElementById("detailDescription");
    const highlights = document.getElementById("detailHighlights");
    const panelTitle = document.getElementById("panelTitle");
    const booking = document.getElementById("detailBooking");
    const whatsapp = document.getElementById("detailWhatsApp");

    document.title = `${tour.title} | Ethio Tour`;
    title.textContent = tour.title;
    location.textContent = tour.location;
    summary.textContent = tour.summary;
    duration.textContent = tour.duration;
    price.textContent = tour.price;
    group.textContent = tour.group;
    image.src = `${photoPrefix()}${tour.image}`;
    image.alt = tour.title;
    description.textContent = tour.description;
    highlights.innerHTML = tour.highlights.map((item) => `<li>${escapeHtml(item)}</li>`).join("");
    panelTitle.textContent = tour.title;
    booking.href = `booking.html?tour=${encodeURIComponent(tour.slug)}`;
    whatsapp.href = whatsappLink(tour);
}

function populateBookingTourSelect() {
    const select = document.getElementById("tour");
    if (!select) {
        return;
    }

    const params = new URLSearchParams(window.location.search);
    const selectedSlug = params.get("tour");

    select.innerHTML = `<option value="">Select a tour</option>${tours.map((tour) => {
        const selected = tour.slug === selectedSlug ? " selected" : "";
        return `<option value="${escapeHtml(tour.title)}"${selected}>${escapeHtml(tour.title)}</option>`;
    }).join("")}`;
}

function setupWhatsAppLinks() {
    document.querySelectorAll("[data-whatsapp]").forEach((link) => {
        if (!link.getAttribute("href") || link.getAttribute("href") === "#") {
            link.href = whatsappLink();
        }
    });
}

function setupNavigation() {
    const header = document.querySelector(".site-header");
    const toggle = document.querySelector(".nav-toggle");

    if (!header || !toggle) {
        return;
    }

    toggle.addEventListener("click", () => {
        const isOpen = header.classList.toggle("nav-open");
        toggle.setAttribute("aria-expanded", String(isOpen));
    });

    const dropdowns = Array.from(document.querySelectorAll(".nav-dropdown"));

    function closeAllDropdowns(except) {
        dropdowns.forEach((dropdown) => {
            if (dropdown === except) {
                return;
            }
            dropdown.classList.remove("is-open");
            const trigger = dropdown.querySelector(".nav-dropdown__trigger");
            if (trigger) {
                trigger.setAttribute("aria-expanded", "false");
            }
        });
    }

    dropdowns.forEach((dropdown) => {
        const trigger = dropdown.querySelector(".nav-dropdown__trigger");
        if (!trigger) {
            return;
        }

        trigger.addEventListener("click", (event) => {
            event.preventDefault();
            const isOpen = dropdown.classList.toggle("is-open");
            trigger.setAttribute("aria-expanded", String(isOpen));
            if (isOpen) {
                closeAllDropdowns(dropdown);
            }
        });

        trigger.addEventListener("keydown", (event) => {
            if (event.key === "Escape") {
                dropdown.classList.remove("is-open");
                trigger.setAttribute("aria-expanded", "false");
                trigger.focus();
            }
        });
    });

    document.addEventListener("click", (event) => {
        if (!event.target.closest(".nav-dropdown")) {
            closeAllDropdowns();
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            closeAllDropdowns();
        }
    });
}

function setupTiltCards() {
    const cards = Array.from(document.querySelectorAll(".tilt-card"));
    if (!cards.length) {
        return;
    }

    const prefersReduced = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (prefersReduced) {
        return;
    }

    const maxTilt = 10;

    function setFromPointer(card, event) {
        const rect = card.getBoundingClientRect();
        const x = Math.min(Math.max(0, event.clientX - rect.left), rect.width);
        const y = Math.min(Math.max(0, event.clientY - rect.top), rect.height);

        const px = x / rect.width;
        const py = y / rect.height;

        const ry = (px - 0.5) * (maxTilt * 2);
        const rx = -(py - 0.5) * (maxTilt * 2);

        card.style.setProperty("--rx", `${rx.toFixed(2)}deg`);
        card.style.setProperty("--ry", `${ry.toFixed(2)}deg`);
        card.style.setProperty("--mx", `${(px * 100).toFixed(2)}%`);
        card.style.setProperty("--my", `${(py * 100).toFixed(2)}%`);
        card.classList.add("is-tilting");
    }

    function reset(card) {
        card.classList.remove("is-tilting");
        card.style.removeProperty("--rx");
        card.style.removeProperty("--ry");
        card.style.removeProperty("--mx");
        card.style.removeProperty("--my");
    }

    cards.forEach((card) => {
        card.addEventListener("pointermove", (event) => setFromPointer(card, event));
        card.addEventListener("pointerleave", () => reset(card));
        card.addEventListener("blur", () => reset(card));
    });
}

function formatDate(date) {
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const day = String(date.getDate()).padStart(2, "0");
    return `${date.getFullYear()}-${month}-${day}`;
}

function setupDateLimits() {
    document.querySelectorAll('input[type="date"]').forEach((input) => {
        input.min = formatDate(new Date());
    });
}

function setFieldError(form, field, message) {
    field.classList.toggle("is-invalid", Boolean(message));
    const error = form.querySelector(`[data-error-for="${field.name}"]`);
    if (error) {
        error.textContent = message;
    }
}

function validateForm(form) {
    let isValid = true;

    form.querySelectorAll("input, select, textarea").forEach((field) => {
        if (field.type === "hidden" || field.name === "website") {
            return;
        }

        let message = "";
        const value = field.value.trim();

        if (field.required && !value) {
            message = "This field is required.";
        } else if (field.type === "email" && value && !field.validity.valid) {
            message = "Enter a valid email address.";
        } else if (field.type === "number" && value) {
            const min = Number(field.min);
            const max = Number(field.max);
            const numberValue = Number(value);
            if (Number.isNaN(numberValue) || numberValue < min || numberValue > max) {
                message = `Enter a number from ${min} to ${max}.`;
            }
        } else if (field.type === "date" && value && field.min && value < field.min) {
            message = "Choose today or a future date.";
        } else if (field.minLength > 0 && value && value.length < field.minLength) {
            message = `Use at least ${field.minLength} characters.`;
        }

        setFieldError(form, field, message);
        if (message) {
            isValid = false;
        }
    });

    return isValid;
}

function setupForms() {
    document.querySelectorAll("form[data-validate]").forEach((form) => {
        const status = form.querySelector("[data-form-status]");

        form.addEventListener("input", (event) => {
            const field = event.target;
            if (field.matches("input, select, textarea")) {
                setFieldError(form, field, "");
            }
        });

        form.addEventListener("submit", (event) => {
            const isValid = validateForm(form);

            if (!isValid) {
                event.preventDefault();
                if (status) {
                    status.textContent = "Please fix the highlighted fields.";
                }
                return;
            }

            if (form.dataset.validate === "contact") {
                event.preventDefault();
                if (status) {
                    status.textContent = "Thanks. Please use WhatsApp or email for the fastest response.";
                }
                form.reset();
                return;
            }

            if (status) {
                status.textContent = "Sending your booking request...";
            }
        });
    });
}

function setupRevealAnimations() {
    const revealItems = document.querySelectorAll(".reveal");
    if (!revealItems.length) {
        return;
    }

    if (!("IntersectionObserver" in window)) {
        revealItems.forEach((item) => item.classList.add("is-visible"));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("is-visible");
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    revealItems.forEach((item) => observer.observe(item));
}

document.addEventListener("DOMContentLoaded", () => {
    renderTourCards();
    renderTourDetail();
    populateBookingTourSelect();
    setupWhatsAppLinks();
    setupNavigation();
    setupTiltCards();
    setupDateLimits();
    setupForms();
    setupRevealAnimations();
});
