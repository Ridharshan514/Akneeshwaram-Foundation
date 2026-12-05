import { useEffect } from "react";
import { useLocation } from "react-router-dom";

export interface SEOHeadProps {
  title?: string;
  description?: string;
  keywords?: string;
  image?: string;
  article?: {
    publishedTime?: string;
    modifiedTime?: string;
    author?: string;
    section?: string;
    tags?: string[];
  };
  event?: {
    startDate?: string;
    endDate?: string;
    locationName?: string;
    locationAddress?: string;
  };
  schema?: Record<string, unknown> | Record<string, unknown>[];
  canonicalUrl?: string;
}

const DEFAULT_TITLE = "Akneeswaram Foundation | Community, Education & Social Initiatives in Sri Lanka";
const DEFAULT_DESCRIPTION = "Official website of Akneeswaram Foundation (அக்னீஸ்வரம் அறக்கட்டளை), a Sri Lankan nonprofit dedicated to free educational seminars, youth narcotics awareness, community development, and social welfare.";
const DEFAULT_KEYWORDS = "Akneeswaram Foundation, Akneeswaram, அக்னீஸ்வரம் அறக்கட்டளை, Sri Lanka charity, educational seminars Sri Lanka, youth awareness drama, Sri Lanka nonprofit, O/L mathematics seminar, A/L physics seminar, community development Sri Lanka";
const BASE_URL = "https://akneeswaram.org";
const DEFAULT_OG_IMAGE = `${BASE_URL}/hero_bg_2.jpg`;

export const SEOHead = ({
  title,
  description = DEFAULT_DESCRIPTION,
  keywords = DEFAULT_KEYWORDS,
  image = DEFAULT_OG_IMAGE,
  article,
  event,
  schema,
  canonicalUrl,
}: SEOHeadProps) => {
  const location = useLocation();
  const currentPath = location.pathname;
  const fullCanonical = canonicalUrl || `${BASE_URL}${currentPath === "/" ? "" : currentPath}`;
  const fullTitle = title
    ? (title.includes("Akneeswaram") ? title : `${title} | Akneeswaram Foundation`)
    : DEFAULT_TITLE;
  const safeImg = (typeof image === "string" && image.trim().length > 0) ? image : DEFAULT_OG_IMAGE;
  const fullImage = safeImg.startsWith("http") ? safeImg : `${BASE_URL}${safeImg.startsWith("/") ? "" : "/"}${safeImg}`;

  useEffect(() => {
    try {
      // 1. Update Document Title
      document.title = fullTitle;

    // Helper to update or create meta tags
    const setMetaTag = (attrName: string, attrVal: string, contentVal: string) => {
      let element = document.querySelector(`meta[${attrName}="${attrVal}"]`);
      if (!element) {
        element = document.createElement("meta");
        element.setAttribute(attrName, attrVal);
        document.head.appendChild(element);
      }
      element.setAttribute("content", contentVal);
    };

    // 2. Standard Meta Tags
    setMetaTag("name", "description", description);
    setMetaTag("name", "keywords", keywords);
    setMetaTag("name", "author", "Akneeswaram Foundation");
    setMetaTag("name", "robots", "index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1");

    // 3. Open Graph Tags
    setMetaTag("property", "og:site_name", "Akneeswaram Foundation");
    setMetaTag("property", "og:title", title || DEFAULT_TITLE);
    setMetaTag("property", "og:description", description);
    setMetaTag("property", "og:url", fullCanonical);
    setMetaTag("property", "og:image", fullImage);
    setMetaTag("property", "og:type", article ? "article" : "website");
    setMetaTag("property", "og:locale", "en_US");
    setMetaTag("property", "og:locale:alternate", "ta_LK");

    // 4. Twitter Card Tags
    setMetaTag("name", "twitter:card", "summary_large_image");
    setMetaTag("name", "twitter:title", title || DEFAULT_TITLE);
    setMetaTag("name", "twitter:description", description);
    setMetaTag("name", "twitter:image", fullImage);

    // 5. Canonical Link
    let canonicalLink = document.querySelector('link[rel="canonical"]');
    if (!canonicalLink) {
      canonicalLink = document.createElement("link");
      canonicalLink.setAttribute("rel", "canonical");
      document.head.appendChild(canonicalLink);
    }
    canonicalLink.setAttribute("href", fullCanonical);

    // 6. Structured Data (Schema.org JSON-LD)
    const scriptId = "seo-structured-data";
    let scriptElement = document.getElementById(scriptId) as HTMLScriptElement | null;
    if (!scriptElement) {
      scriptElement = document.createElement("script");
      scriptElement.id = scriptId;
      scriptElement.type = "application/ld+json";
      document.head.appendChild(scriptElement);
    }

    // Combine base organization schema with page-specific schema
    const baseOrgSchema = {
      "@context": "https://schema.org",
      "@type": "NGO",
      "@id": `${BASE_URL}/#organization`,
      name: "Akneeswaram Foundation",
      alternateName: [
        "அக்னீஸ்வரம் அறக்கட்டளை",
        "Akneeshwaram",
        "Akneeswaram Foundation Sri Lanka",
        "අක්නීෂ්වරම් පදනම"
      ],
      url: BASE_URL,
      logo: `${BASE_URL}/logo.png`,
      image: `${BASE_URL}/hero_bg_2.jpg`,
      description: DEFAULT_DESCRIPTION,
      foundingDate: "2015",
      founder: {
        "@type": "Person",
        name: "சுதானந்த சுவாமிகள்",
        jobTitle: "Founder & President"
      },
      address: {
        "@type": "PostalAddress",
        streetAddress: "123 Independence Ave",
        addressLocality: "Colombo 07",
        addressCountry: "LK"
      },
      contactPoint: {
        "@type": "ContactPoint",
        telephone: "+94-11-234-5678",
        contactType: "general inquiries",
        email: "hello@akneeshwaram.org",
        availableLanguage: ["English", "Tamil", "Sinhala"]
      }
    };

    let fullJsonLd: Record<string, unknown> | Record<string, unknown>[] = baseOrgSchema;
    if (schema) {
      if (Array.isArray(schema)) {
        fullJsonLd = [baseOrgSchema, ...schema];
      } else {
        fullJsonLd = [baseOrgSchema, schema];
      }
    }

      scriptElement.textContent = JSON.stringify(fullJsonLd);
    } catch (e) {
      console.warn("SEOHead meta update error:", e);
    }
  }, [title, fullTitle, description, keywords, fullCanonical, fullImage, article, event, schema]);

  return null;
};

export default SEOHead;
