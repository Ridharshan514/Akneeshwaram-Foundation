import { describe, it, expect, vi, afterEach } from "vitest";
import { fetchSiteContent, defaultSettings, defaultStats } from "@/services/contentApi";

describe("fetchSiteContent", () => {
  afterEach(() => {
    vi.restoreAllMocks();
  });

  it("loads content from static JSON cache and merges default settings", async () => {
    const mockPayload = {
      settings: { site_name: "Akneeswaram Custom" },
      blogPosts: [
        {
          id: 99,
          title: "Test Seminar",
          category: "Education",
          date: "2026-09-20",
          readTime: "3 min",
          image: "/test.jpg",
          excerpt: "Excerpt",
          author: "Admin",
          content: "<p>Body</p>",
        },
      ],
    };

    const fetchMock = vi.spyOn(globalThis, "fetch").mockResolvedValueOnce({
      ok: true,
      json: async () => mockPayload,
    } as Response);

    const result = await fetchSiteContent();

    expect(fetchMock).toHaveBeenCalledTimes(1);
    expect(String(fetchMock.mock.calls[0][0])).toContain("/api/cache/content.json");
    expect(result.blogPosts).toHaveLength(1);
    expect(result.blogPosts[0].title).toBe("Test Seminar");
    expect(result.settings.site_name).toBe("Akneeswaram Custom");
    // Unspecified settings fall back to defaultSettings
    expect(result.settings.contact_details.email).toBe(defaultSettings.contact_details.email);
  });

  it("falls back to live PHP API when static JSON cache is unavailable", async () => {
    const livePayload = {
      blogPosts: [
        {
          id: 100,
          title: "Live API Post",
          category: "Community",
          date: "2026-09-21",
          readTime: "2 min",
          image: "/live.jpg",
          excerpt: "Live excerpt",
          author: "Editor",
          content: "<p>Live</p>",
        },
      ],
    };

    const fetchMock = vi
      .spyOn(globalThis, "fetch")
      .mockResolvedValueOnce({ ok: false, status: 404 } as Response)
      .mockResolvedValueOnce({
        ok: true,
        json: async () => livePayload,
      } as Response);

    const result = await fetchSiteContent();

    expect(fetchMock).toHaveBeenCalledTimes(2);
    expect(String(fetchMock.mock.calls[1][0])).toBe("/api/?action=get_content");
    expect(result.blogPosts[0].title).toBe("Live API Post");
  });

  it("returns bundled offline defaults when both cache and live API fail", async () => {
    vi.spyOn(globalThis, "fetch").mockRejectedValue(new Error("Network offline"));
    const warnSpy = vi.spyOn(console, "warn").mockImplementation(() => {});

    const result = await fetchSiteContent();

    expect(result.settings.site_name).toBe(defaultSettings.site_name);
    expect(result.stats).toEqual(defaultStats);
    expect(result.blogPosts.length).toBeGreaterThan(0);
    expect(warnSpy).toHaveBeenCalled();
  });
});
