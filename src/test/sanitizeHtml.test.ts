import { describe, it, expect } from "vitest";
import { sanitizeHtml } from "@/lib/sanitizeHtml";

describe("sanitizeHtml", () => {
  it("preserves safe rich-text formatting tags and valid links/images", () => {
    const input =
      '<h2>Seminar Report</h2><p>Conducted with <strong>120 students</strong>. <a href="https://akneeswaram.org/projects">Learn more</a></p><img src="/uploads/images/photo.webp" alt="Students" />';
    const output = sanitizeHtml(input);

    expect(output).toContain("<h2>Seminar Report</h2>");
    expect(output).toContain("<strong>120 students</strong>");
    expect(output).toContain('href="https://akneeswaram.org/projects"');
    expect(output).toContain('src="/uploads/images/photo.webp"');
  });

  it("strips script, iframe, and inline event handler attributes", () => {
    const input =
      '<p>Hello</p><script>alert(1)</script><iframe src="https://evil.example"></iframe><img src="/a.jpg" onerror="alert(2)" onclick="alert(3)" />';
    const output = sanitizeHtml(input);

    expect(output).toContain("<p>Hello</p>");
    expect(output).not.toContain("<script");
    expect(output).not.toContain("<iframe");
    expect(output).not.toContain("onerror");
    expect(output).not.toContain("onclick");
  });

  it("removes javascript: and data:text/html URLs from href and src attributes", () => {
    const input =
      '<a href="javascript:alert(1)">Click</a><a href="  JaVaScRiPt:alert(2)">Click2</a><a href="data:text/html,<script>alert(3)</script>">Click3</a>';
    const output = sanitizeHtml(input);

    expect(output).not.toContain("javascript:");
    expect(output).not.toContain("JaVaScRiPt:");
    expect(output).not.toContain("data:text/html");
    expect(output).toContain("Click");
  });

  it("returns empty string for empty input", () => {
    expect(sanitizeHtml("")).toBe("");
  });
});
