/**
 * Akneeshwaram Content API Client
 * Dynamic Hydration Service with 0ms Cache & Local Fallback
 */

import { blogPosts as fallbackBlogPosts, type BlogPost } from "@/data/blogPosts";

export interface SiteSettings {
  secret_admin_slug?: string;
  site_name?: string;
  taglines?: { text: string; lang: string }[];
  hero_images?: string[];
  mission_title?: string;
  mission_text?: string;
  founder_quote?: string;
  founder_name?: string;
  founder_title?: string;
  founder_image?: string;
  announcement_banner?: {
    enabled: boolean;
    text: string;
    link: string;
    bg_color?: string;
    text_color?: string;
  };
  contact_details?: {
    address: string;
    phone: string;
    email: string;
    office_hours: string;
    map_url: string;
  };
  social_links?: { platform: string; url: string }[];
  nav_menu?: { href: string; label: string; visible: boolean }[];
  homepage_sections?: { id: string; name: string; enabled: boolean }[];
  seo_defaults?: {
    meta_title: string;
    meta_description: string;
    keywords: string;
    og_image: string;
  };
  donations?: {
    enabled: boolean;
    campaign_title: string;
    goal_amount: number;
    raised_amount: number;
    currency: string;
    suggested_amounts: number[];
    bank_details: {
      bank_name: string;
      account_name: string;
      account_number: string;
      branch: string;
      swift_code: string;
    };
  };
}

export interface ImpactStat {
  id: number;
  metric_key: string;
  label_en: string;
  label_ta?: string;
  value: number;
  prefix?: string;
  suffix?: string;
  display_order?: number;
}

export interface ProgramItem {
  id: number;
  title: string;
  slug: string;
  tag: string;
  description: string;
  details_html?: string;
  image: string;
  video_url?: string;
  status: string;
  start_date: string;
  location: string;
  display_order?: number;
}

export interface TeamMemberItem {
  id: number;
  name: string;
  role_en: string;
  role_ta?: string;
  bio_en?: string;
  bio_ta?: string;
  image?: string;
  initials?: string;
  display_order?: number;
}

export interface GalleryItem {
  id: number;
  album_id?: number;
  type?: string;
  src: string;
  thumb?: string;
  alt: string;
  category: string;
  span: "tall" | "wide" | "normal";
  display_order?: number;
}

export interface DocumentItem {
  id: number;
  title: string;
  category: string;
  file_path: string;
  file_size: string;
  published_year: string;
  download_count?: number;
}

export interface SiteContentPayload {
  generated_at?: string;
  settings: SiteSettings;
  stats: ImpactStat[];
  blogPosts: BlogPost[];
  programs: ProgramItem[];
  team: TeamMemberItem[];
  gallery: GalleryItem[];
  documents: DocumentItem[];
}

export const defaultSettings: SiteSettings = {
  secret_admin_slug: "admin-portal-change-me",
  site_name: "AKNEESHWARAM",
  taglines: [
    { text: "சுதந்திரக்காற்றை சுவாசிப்போம்", lang: "Tamil" },
    { text: "නිදහසේ මඳනල අත් විඳිමු", lang: "Sinhala" },
    { text: "Let us breathe the air of freedom", lang: "English" }
  ],
  hero_images: [
    "/hero_bg_2.jpg",
    "/about_bg.jpg",
    "/hero_bg_3.jpg",
    "/activity_1.jpg"
  ],
  mission_title: "Restoring Hope, Rebuilding Lives",
  mission_text: "To create a world where every individual has the opportunity to thrive. We are dedicated to breaking the cycle of poverty through sustainable development, education, and community empowerment.",
  founder_quote: "The strength of a nation lies not in its cities, but in the self-reliance of its villages. Akneeshwaram was born from a desire to see every child educated, every family healthy, and every community empowered.",
  founder_name: "சுதானந்த சுவாமிகள்",
  founder_title: "நிறுவனர் & தலைவர், அக்னீஸ்வரம் அறக்கட்டளை",
  founder_image: "/founder_new.jpg",
  announcement_banner: {
    enabled: false,
    text: "Welcome to the Akneeshwaram Foundation official website.",
    link: "/about"
  },
  contact_details: {
    address: "123 Independence Ave, Colombo 07, Sri Lanka",
    phone: "+94 11 234 5678",
    email: "hello@akneeshwaram.org",
    office_hours: "Mon - Fri: 9AM - 5PM",
    map_url: "https://maps.google.com"
  },
  social_links: [
    { platform: "Facebook", url: "#" },
    { platform: "Instagram", url: "#" },
    { platform: "Twitter", url: "#" },
    { platform: "LinkedIn", url: "#" }
  ],
  nav_menu: [
    { href: "/", label: "Home", visible: true },
    { href: "/about", label: "About", visible: true },
    { href: "/projects", label: "Projects", visible: true },
    { href: "/gallery", label: "Gallery", visible: true },
    { href: "/blog", label: "Blog", visible: true },
    { href: "/contact", label: "Contact", visible: true }
  ]
};

export const defaultStats: ImpactStat[] = [
  { id: 1, metric_key: "villages", label_en: "Villages Reached", label_ta: "கிராமங்கள்", value: 50, suffix: "+" },
  { id: 2, metric_key: "volunteers", label_en: "Active Volunteers", label_ta: "தன்னார்வலர்கள்", value: 1200, suffix: "+" },
  { id: 3, metric_key: "lives", label_en: "Lives Impacted", label_ta: "பயனடைந்தோர்", value: 5000, suffix: "+" },
  { id: 4, metric_key: "years", label_en: "Years of Service", label_ta: "சேவை ஆண்டுகள்", value: 10, suffix: "+" }
];

export const defaultTeam: TeamMemberItem[] = [
  {
    id: 1,
    name: "சுதானந்த சுவாமிகள்",
    role_en: "Founder & President",
    role_ta: "நிறுவனர் & தலைவர் (Founder & President)",
    image: "/founder_new.jpg",
    bio_ta: "அக்னீஸ்வரம் அறக்கட்டளையின் வழிகாட்டலும் நிறுவனருமாக இருந்து சமூக விழிப்புணர்வு மற்றும் கல்வி மறுமலர்ச்சிப் பணிகளை வழிநடத்தி வருகின்றார்."
  },
  {
    id: 2,
    name: "Y. Santharuban",
    role_en: "Director",
    role_ta: "பணிப்பாளர் (Director)",
    initials: "YS",
    bio_ta: "அக்னீஸ்வரம் அறக்கட்டளையின் செயற்பாடுகள், சமூக விழிப்புணர்வு மற்றும் திட்ட ஒருங்கிணைப்புப் பணிகளை வழிநடத்தி வருகின்றார்."
  }
];

export const defaultPrograms: ProgramItem[] = [
  {
    id: 1,
    title: "போதைப்பொருள் ஒழிப்பு விழிப்புணர்வு வீதி நாடகம்",
    slug: "street-drama-awareness",
    tag: "விழிப்புணர்வு (Awareness)",
    description: "மாணவர்களிடையே போதைப்பொருள் பாவனையின் தீமைகள் மற்றும் சமூகப் பொறுப்பு தொடர்பான நாடளாவிய வீதி நாடக விழிப்புணர்வு.",
    image: "/street_drama_05.jpg",
    status: "ongoing",
    start_date: "2024",
    location: "Islandwide, Sri Lanka"
  },
  {
    id: 2,
    title: "உயர் தர மாணவர்களுக்கான Physics கருத்தரங்கு",
    slug: "al-physics-seminar",
    tag: "கல்வி (Education)",
    description: "உயர் தர மாணவர்களின் பரீட்சை வெற்றிக்கான விசேட இலவச இயற்பியல் பாடக் கருத்தரங்கு வழிகாட்டல் தொடர்.",
    image: "/seminar_physics_pariyovan.jpg",
    status: "completed",
    start_date: "2024",
    location: "இ/ எம்பி பரியோவன் தமிழ்தேசிய கல்லூரி"
  },
  {
    id: 3,
    title: "சாதாரண தர இலவச கணிதப் பாடக் கருத்தரங்கு",
    slug: "ol-maths-seminar-hayes",
    tag: "கல்வி (Education)",
    description: "க.பொ.த சாதாரண தர மாணவர்களுக்கான இலவச விசேட கணிதப் பாடப் பயிற்சிகளும் வழிகாட்டல் செயலமர்வுகளும்.",
    image: "/seminar_maths_hayes.jpg",
    status: "completed",
    start_date: "2024",
    location: "R/ EMB Hayes தமிழ் மகா வித்தியாலயம்"
  },
  {
    id: 4,
    title: "இளைஞர் நல்வாழ்வு & கலை ஆற்றுகைகள்",
    slug: "youth-welfare-drama",
    tag: "சமூகம் (Community)",
    description: "சிவாலயா ஆற்றுகைக் குழுவினருடன் இணைந்து மாணவர்களிடையே விழிப்புணர்வை ஏற்படுத்தும் கலை நயமிக்க வீதி நாடகங்கள்.",
    image: "/street_drama_04.jpg",
    status: "ongoing",
    start_date: "2024",
    location: "Sri Lanka"
  },
  {
    id: 5,
    title: "பாடசாலை மட்ட இலவசப் பயிற்சிக் கருத்தரங்குகள்",
    slug: "school-level-seminars",
    tag: "கல்வி (Education)",
    description: "பிரதேச மட்டத்தில் பின்தங்கிய பாடசாலை மாணவர்களுக்கு சமமான கற்றல் வாய்ப்புகளை வழங்கும் இலவசக் கருத்தரங்குகள்.",
    image: "/seminar_maths_almackiya.jpg",
    status: "completed",
    start_date: "2024",
    location: "R/ AL MACYIA முஸ்லிம் மகா வித்தியாலயம்"
  },
  {
    id: 6,
    title: "சமூகப் பாதுகாப்பு & போதைப்பொருள் ஒழிப்பு",
    slug: "community-safety",
    tag: "விழிப்புணர்வு (Awareness)",
    description: "இளைய தலைமுறையினரை நல்வழிப்படுத்தும் முகமாக ஒழுங்கமைக்கப்படும் தொடர்ச்சியான பாடசாலை விழிப்புணர்வுத் திட்டங்கள்.",
    image: "/street_drama_03.jpg",
    status: "ongoing",
    start_date: "2024",
    location: "Northern & Eastern Provinces"
  }
];

export async function fetchSiteContent(): Promise<SiteContentPayload> {
  const defaultPayload: SiteContentPayload = {
    settings: defaultSettings,
    stats: defaultStats,
    blogPosts: fallbackBlogPosts,
    programs: defaultPrograms,
    team: defaultTeam,
    gallery: [],
    documents: []
  };

  try {
    // 1. Try fetching compiled static JSON cache (instant 0ms response)
    const res = await fetch("/api/cache/content.json?v=" + Date.now(), {
      cache: "no-cache"
    });
    if (res.ok) {
      const data = await res.json();
      if (data && data.blogPosts && data.blogPosts.length > 0) {
        return {
          ...defaultPayload,
          ...data,
          settings: { ...defaultSettings, ...(data.settings || {}) }
        };
      }
    }
  } catch (err) {
    console.warn("Could not load /api/cache/content.json, trying live API...", err);
  }

  try {
    // 2. Try live API fallback
    const res = await fetch("/api/?action=get_content", { cache: "no-cache" });
    if (res.ok) {
      const data = await res.json();
      if (data && data.blogPosts) {
        return {
          ...defaultPayload,
          ...data,
          settings: { ...defaultSettings, ...(data.settings || {}) }
        };
      }
    }
  } catch (err) {
    console.warn("Live API unavailable, using built-in offline data.");
  }

  return defaultPayload;
}
