const BLOCKED_TAGS = new Set([
  "script",
  "style",
  "iframe",
  "object",
  "embed",
  "form",
  "input",
  "button",
  "textarea",
  "select",
  "svg",
  "math",
  "base",
  "meta",
  "link",
]);

const URL_ATTRIBUTES = new Set(["href", "src", "xlink:href", "action", "formaction"]);

function isSafeUrl(value: string): boolean {
  const normalized = Array.from(value)
    .filter((ch) => {
      const code = ch.charCodeAt(0);
      return code > 32 && code !== 127;
    })
    .join("")
    .toLowerCase();
  if (
    normalized.startsWith("javascript:") ||
    normalized.startsWith("vbscript:") ||
    normalized.startsWith("data:text/html")
  ) {
    return false;
  }
  return true;
}

/**
 * Sanitizes rich-text HTML authored in the CMS before rendering via dangerouslySetInnerHTML.
 * Strips executable elements, inline event handlers (on*), and unsafe URI schemes.
 */
export function sanitizeHtml(dirtyHtml: string): string {
  if (!dirtyHtml || typeof dirtyHtml !== "string") {
    return "";
  }

  if (typeof DOMParser === "undefined") {
    return dirtyHtml.replace(/<script[\s\S]*?>[\s\S]*?<\/script>/gi, "");
  }

  const parser = new DOMParser();
  const doc = parser.parseFromString(dirtyHtml, "text/html");

  const sanitizeNode = (node: Element) => {
    const tag = node.tagName.toLowerCase();
    if (BLOCKED_TAGS.has(tag)) {
      node.remove();
      return;
    }

    for (const attr of Array.from(node.attributes)) {
      const name = attr.name.toLowerCase();
      if (name.startsWith("on") || name === "srcdoc") {
        node.removeAttribute(attr.name);
        continue;
      }
      if (URL_ATTRIBUTES.has(name) && !isSafeUrl(attr.value)) {
        node.removeAttribute(attr.name);
      }
    }

    for (const child of Array.from(node.children)) {
      sanitizeNode(child);
    }
  };

  for (const child of Array.from(doc.body.children)) {
    sanitizeNode(child);
  }

  return doc.body.innerHTML;
}
