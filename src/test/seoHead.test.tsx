import { describe, it, expect, beforeEach } from "vitest";
import { render } from "@testing-library/react";
import { MemoryRouter } from "react-router-dom";
import SEOHead from "@/components/SEOHead";

describe("SEOHead", () => {
  beforeEach(() => {
    document.title = "";
    document.head.innerHTML = "";
  });

  it("updates document title, meta description, canonical link, and JSON-LD schema", () => {
    render(
      <MemoryRouter initialEntries={["/projects"]}>
        <SEOHead
          title="Our Projects"
          description="Community and educational projects across Sri Lanka."
          schema={{
            "@context": "https://schema.org",
            "@type": "CollectionPage",
            name: "Projects",
          }}
        />
      </MemoryRouter>
    );

    expect(document.title).toBe("Our Projects | Akneeswaram Foundation");

    const descMeta = document.querySelector('meta[name="description"]');
    expect(descMeta?.getAttribute("content")).toBe(
      "Community and educational projects across Sri Lanka."
    );

    const canonical = document.querySelector('link[rel="canonical"]');
    expect(canonical?.getAttribute("href")).toBe("https://akneeswaram.org/projects");

    const jsonLdScript = document.getElementById("seo-structured-data");
    expect(jsonLdScript).not.toBeNull();
    const parsed = JSON.parse(jsonLdScript?.textContent || "[]");
    expect(Array.isArray(parsed)).toBe(true);
    expect(parsed[0]["@type"]).toBe("NGO");
    expect(parsed[1]["@type"]).toBe("CollectionPage");
  });

  it("does not duplicate brand name when title already contains Akneeswaram", () => {
    render(
      <MemoryRouter initialEntries={["/about"]}>
        <SEOHead title="About Akneeswaram Foundation" />
      </MemoryRouter>
    );

    expect(document.title).toBe("About Akneeswaram Foundation");
  });
});
