// Accordion functionality
const headers = document.querySelectorAll(".accordion-header");

headers.forEach(header => {
  header.addEventListener("click", () => {
    const content = header.nextElementSibling;

    // Extract number from the header text
    const numberMatch = header.textContent.match(/\d[\d\s]+/); // finds numbers like 1091 or 7827 170 170
    if (numberMatch) {
      const number = numberMatch[0].replace(/\s+/g, ""); // remove spaces
      // Open dialer
      window.location.href = `tel:${number}`;
    }

    // Close all other accordions first (only one open at a time)
    document.querySelectorAll(".accordion-content").forEach(c => {
      if (c !== content) {
        c.style.display = "none";
      }
    });

    // Toggle current accordion
    content.style.display = content.style.display === "block" ? "none" : "block";
  });
});
