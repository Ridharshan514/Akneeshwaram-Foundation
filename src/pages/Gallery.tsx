import { useState, useCallback } from "react";
import { motion, AnimatePresence } from "framer-motion";
import { X, ChevronLeft, ChevronRight, ZoomIn, Camera } from "lucide-react";
import Header from "@/components/Header";
import Footer from "@/components/Footer";
import PageHeader from "@/components/PageHeader";
import SEOHead from "@/components/SEOHead";

interface GalleryImage {
  id: number;
  src: string;
  alt: string;
  category: string;
  span: "tall" | "wide" | "normal";
}

const galleryImages: GalleryImage[] = [
  // --- 1. Street Drama Awareness Campaigns (போதைப்பொருள் ஒழிப்பு வீதி நாடகங்கள்) ---
  {
    id: 1,
    src: "/street_drama_05.jpg",
    alt: "போதைப்பொருள் ஒழிப்பு விழிப்புணர்வு வீதி நாடகம் - வ/பூந்தோட்டம் மகா வித்தியாலயம்",
    category: "விழிப்புணர்வு (Awareness)",
    span: "wide",
  },
  {
    id: 2,
    src: "/street_drama_04.jpg",
    alt: "போதைப்பொருள் ஒழிப்பு விழிப்புணர்வு வீதி நாடகம் - கந்தபுரம் வாணி வித்தியாலயம்",
    category: "விழிப்புணர்வு (Awareness)",
    span: "tall",
  },
  {
    id: 3,
    src: "/street_drama_03.jpg",
    alt: "போதைப்பொருள் ஒழிப்பு விழிப்புணர்வு வீதி நாடகம் - கிளி/முரசுமோட்டை மத்திய கல்லூரி",
    category: "விழிப்புணர்வு (Awareness)",
    span: "normal",
  },
  {
    id: 4,
    src: "/street_drama_02.jpg",
    alt: "போதைப்பொருள் ஒழிப்பு விழிப்புணர்வு வீதி நாடகம் - விவேகானந்தா வித்தியாலயம்",
    category: "விழிப்புணர்வு (Awareness)",
    span: "wide",
  },
  {
    id: 5,
    src: "/street_drama_01.jpg",
    alt: "போதைப்பொருள் ஒழிப்பு விழிப்புணர்வு வீதி நாடகம் - அம்பாள்புரம் விசேட தேவைகள் கொண்டோர் பாடசாலை",
    category: "விழிப்புணர்வு (Awareness)",
    span: "tall",
  },
  {
    id: 6,
    src: "/street_drama_06.jpg",
    alt: "போதைப்பொருள் ஒழிப்பு விழிப்புணர்வு வீதி நாடகம் - கலைவாணி வித்தியாலயம்",
    category: "விழிப்புணர்வு (Awareness)",
    span: "normal",
  },

  // --- 2. Free Educational Seminars (இலவசக் கருத்தரங்குகள்) ---
  {
    id: 21,
    src: "/seminar_maths_kanniya.jpg",
    alt: "சாதாரண தர கணிதப் பாடக் கருத்தரங்கு - திருகோணமலை கன்னியா இராவணேஸ்வரன் தமிழ் வித்தியாலயம்",
    category: "கல்வி (Education)",
    span: "wide",
  },
  {
    id: 7,
    src: "/seminar_physics_pariyovan.jpg",
    alt: "உயர் தர மாணவர்களுக்கான Physics கருத்தரங்கு - இ/ எம்பி பரியோவன் தமிழ்தேசிய கல்லூரி",
    category: "கல்வி (Education)",
    span: "wide",
  },
  {
    id: 8,
    src: "/seminar_maths_hayes.jpg",
    alt: "சாதாரண தர கணிதப் பாடக் கருத்தரங்கு - R/ EMB Hayes தமிழ் மகா வித்தியாலயம்",
    category: "கல்வி (Education)",
    span: "tall",
  },
  {
    id: 9,
    src: "/seminar_maths_almackiya.jpg",
    alt: "கணிதப் பாடக் கருத்தரங்கு - R/ AL MACYIA முஸ்லிம் மகா வித்தியாலயம்",
    category: "கல்வி (Education)",
    span: "normal",
  },
  {
    id: 10,
    src: "/seminar_maths_aigburth.jpg",
    alt: "கணிதப் பாடக் கருத்தரங்கு - R/ Aigburth தமிழ் வித்தியாலயம்",
    category: "கல்வி (Education)",
    span: "wide",
  },
  {
    id: 11,
    src: "/seminar_maths_springwood.jpg",
    alt: "கணிதப் பாடக் கருத்தரங்கு - R/ Springwood தமிழ் வித்தியாலயம்",
    category: "கல்வி (Education)",
    span: "tall",
  },
  {
    id: 12,
    src: "/seminar_maths_madampe.jpg",
    alt: "கணிதப் பாடக் கருத்தரங்கு - R/ Madampe தமிழ் மகா வித்தியாலயம்",
    category: "கல்வி (Education)",
    span: "normal",
  },
  {
    id: 13,
    src: "/seminar_maths_meddakanda.jpg",
    alt: "கணிதப் பாடக் கருத்தரங்கு - R/ Meddakanda தமிழ் வித்தியாலயம்",
    category: "கல்வி (Education)",
    span: "wide",
  },

  // --- 3. Leadership & Foundation Milestones ---
  {
    id: 14,
    src: "/founder_new.jpg",
    alt: "நிறுவனர் சுதானந்த சுவாமிகள் - தலைமைத்துவ உரை",
    category: "Leadership",
    span: "tall",
  },
  {
    id: 15,
    src: "/founder_green.jpg",
    alt: "சுதானந்த சுவாமிகள் - அறக்கட்டளை விசேட நிகழ்வு",
    category: "Leadership",
    span: "normal",
  },

  // --- 4. Community & Student Support ---
  {
    id: 16,
    src: "/activity_1.jpg",
    alt: "பாடசாலை மாணவர்களுக்கான இலவசக் கல்வி உபகரணங்கள் வழங்கல்",
    category: "கல்வி (Education)",
    span: "normal",
  },
  {
    id: 17,
    src: "/activity_3.jpg",
    alt: "முதியோர் நல்வாழ்வு மற்றும் நிவாரண உதவி",
    category: "சமூகம் (Community)",
    span: "wide",
  },
  {
    id: 18,
    src: "/activity_4.jpg",
    alt: "இளைஞர் திறன் மேம்பாட்டு செயலமர்வு",
    category: "சமூகம் (Community)",
    span: "tall",
  },
  {
    id: 19,
    src: "/hero_bg_2.jpg",
    alt: "அக்னீஸ்வரம் அறக்கட்டளை சமூக நற்பணி ஒன்றுகூடல்",
    category: "சமூகம் (Community)",
    span: "normal",
  },
  {
    id: 20,
    src: "/hero_bg_3.jpg",
    alt: "கிராமிய சமூக மேம்பாட்டு வழிகாட்டல் நிகழ்வு",
    category: "சமூகம் (Community)",
    span: "normal",
  },
];

const categories = [
  "All",
  "விழிப்புணர்வு (Awareness)",
  "கல்வி (Education)",
  "சமூகம் (Community)",
  "Leadership",
];

import { useContent } from "@/context/ContentContext";

const Gallery = () => {
  const { gallery: dynamicGallery } = useContent();
  const [activeCategory, setActiveCategory] = useState("All");
  const [lightboxIndex, setLightboxIndex] = useState<number | null>(null);

  const allGalleryItems = (dynamicGallery && dynamicGallery.length > 0)
    ? dynamicGallery
    : galleryImages;

  const filtered = activeCategory === "All"
    ? allGalleryItems
    : allGalleryItems.filter((img) => img.category === activeCategory);

  const openLightbox = useCallback((index: number) => setLightboxIndex(index), []);
  const closeLightbox = useCallback(() => setLightboxIndex(null), []);

  const goNext = useCallback(() => {
    setLightboxIndex((prev) => (prev !== null ? (prev + 1) % filtered.length : null));
  }, [filtered.length]);

  const goPrev = useCallback(() => {
    setLightboxIndex((prev) => (prev !== null ? (prev - 1 + filtered.length) % filtered.length : null));
  }, [filtered.length]);

  // Keyboard navigation
  const handleKeyDown = useCallback(
    (e: React.KeyboardEvent) => {
      if (e.key === "Escape") closeLightbox();
      if (e.key === "ArrowRight") goNext();
      if (e.key === "ArrowLeft") goPrev();
    },
    [closeLightbox, goNext, goPrev]
  );

  return (
    <main className="min-h-screen pb-16 lg:pb-0" onKeyDown={handleKeyDown} tabIndex={-1}>
      <SEOHead
        title="Photo & Media Gallery | Akneeswaram Foundation Activities"
        description="Visual gallery documenting Akneeswaram Foundation educational seminars, rural school book donations, youth anti-drug awareness dramas, and cultural events across Sri Lanka."
        keywords="Akneeswaram photos, educational seminars Sri Lanka gallery, anti drug street drama images, rural school donations photo gallery"
        canonicalUrl="/gallery"
        schema={{
          "@context": "https://schema.org",
          "@type": "ImageGallery",
          "name": "Akneeswaram Foundation Photographic Archive",
          "url": "https://akneeswaram.org/gallery",
          "description": "Photographic documentation of grassroots educational, social welfare, and cultural initiatives organized by Akneeswaram Foundation.",
          "publisher": {
            "@type": "NGO",
            "name": "Akneeswaram Foundation",
            "url": "https://akneeswaram.org"
          }
        }}
      />
      <Header />
      <PageHeader
        title="Gallery"
        subtitle="Moments that capture our journey of impact and compassion"
        backgroundImage="/hero_bg_2.jpg"
      />

      {/* Category Filters */}
      <section className="py-4 sm:py-6 bg-background sticky top-14 sm:top-16 z-30 border-b border-border/50 backdrop-blur-lg bg-background/90">
        <div className="container mx-auto px-5 sm:px-6">
          <div className="flex gap-2 overflow-x-auto scrollbar-hide pb-1">
            {categories.map((cat) => (
              <motion.button
                key={cat}
                onClick={() => setActiveCategory(cat)}
                className={`px-4 py-2 rounded-full text-xs sm:text-sm font-semibold whitespace-nowrap transition-all duration-300 ${
                  activeCategory === cat
                    ? "bg-primary text-primary-foreground shadow-lg"
                    : "bg-muted text-muted-foreground hover:bg-muted/80"
                }`}
                whileTap={{ scale: 0.95 }}
              >
                {cat}
              </motion.button>
            ))}
          </div>
        </div>
      </section>

      {/* Masonry Grid */}
      <section className="py-8 sm:py-12 lg:py-16">
        <div className="container mx-auto px-5 sm:px-6">
          <motion.div
            className="columns-2 md:columns-3 lg:columns-4 gap-3 sm:gap-4"
            layout
          >
            <AnimatePresence mode="popLayout">
              {filtered.map((image, index) => (
                <motion.div
                  key={image.id}
                  layout
                  initial={{ opacity: 0, scale: 0.8 }}
                  animate={{ opacity: 1, scale: 1 }}
                  exit={{ opacity: 0, scale: 0.8 }}
                  transition={{ duration: 0.4, delay: index * 0.05 }}
                  className="mb-3 sm:mb-4 break-inside-avoid group cursor-pointer"
                  onClick={() => openLightbox(index)}
                >
                  <div className="relative overflow-hidden rounded-xl sm:rounded-2xl">
                    <img
                      src={image.src}
                      alt={image.alt}
                      className={`w-full object-cover transition-transform duration-700 group-hover:scale-110 ${
                        image.span === "tall"
                          ? "aspect-[3/4]"
                          : image.span === "wide"
                          ? "aspect-[4/3]"
                          : "aspect-square"
                      }`}
                      loading="lazy"
                    />
                    {/* Hover Overlay */}
                    <div className="absolute inset-0 bg-gradient-to-t from-secondary/80 via-secondary/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col items-center justify-end p-4">
                      <div className="absolute top-4 right-4">
                        <div className="w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center">
                          <ZoomIn className="w-4 h-4 text-white" />
                        </div>
                      </div>
                      <span className="text-xs font-semibold text-accent uppercase tracking-wider mb-1">
                        {image.category}
                      </span>
                      <span className="text-sm sm:text-base font-bold text-white text-center font-display">
                        {image.alt}
                      </span>
                    </div>
                  </div>
                </motion.div>
              ))}
            </AnimatePresence>
          </motion.div>

          {filtered.length === 0 && (
            <div className="text-center py-20">
              <Camera className="w-12 h-12 text-muted-foreground/40 mx-auto mb-4" />
              <p className="text-muted-foreground text-lg">No images found in this category.</p>
            </div>
          )}
        </div>
      </section>

      {/* Lightbox */}
      <AnimatePresence>
        {lightboxIndex !== null && (
          <motion.div
            className="fixed inset-0 z-50 bg-black/95 backdrop-blur-xl flex items-center justify-center"
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            onClick={closeLightbox}
          >
            {/* Close button */}
            <motion.button
              className="absolute top-4 right-4 sm:top-6 sm:right-6 z-50 w-12 h-12 rounded-full bg-white/10 backdrop-blur-sm flex items-center justify-center text-white hover:bg-white/20 transition-colors"
              onClick={closeLightbox}
              whileHover={{ scale: 1.1 }}
              whileTap={{ scale: 0.9 }}
            >
              <X className="w-5 h-5" />
            </motion.button>

            {/* Navigation */}
            <motion.button
              className="absolute left-2 sm:left-6 z-50 w-12 h-12 rounded-full bg-white/10 backdrop-blur-sm flex items-center justify-center text-white hover:bg-white/20 transition-colors"
              onClick={(e) => { e.stopPropagation(); goPrev(); }}
              whileHover={{ scale: 1.1 }}
              whileTap={{ scale: 0.9 }}
            >
              <ChevronLeft className="w-6 h-6" />
            </motion.button>

            <motion.button
              className="absolute right-2 sm:right-6 z-50 w-12 h-12 rounded-full bg-white/10 backdrop-blur-sm flex items-center justify-center text-white hover:bg-white/20 transition-colors"
              onClick={(e) => { e.stopPropagation(); goNext(); }}
              whileHover={{ scale: 1.1 }}
              whileTap={{ scale: 0.9 }}
            >
              <ChevronRight className="w-6 h-6" />
            </motion.button>

            {/* Image */}
            <motion.div
              className="max-w-5xl max-h-[85vh] mx-4 sm:mx-8"
              onClick={(e) => e.stopPropagation()}
              key={lightboxIndex}
              initial={{ opacity: 0, scale: 0.9 }}
              animate={{ opacity: 1, scale: 1 }}
              exit={{ opacity: 0, scale: 0.9 }}
              transition={{ duration: 0.3 }}
            >
              <img
                src={filtered[lightboxIndex].src}
                alt={filtered[lightboxIndex].alt}
                className="max-h-[75vh] w-auto mx-auto rounded-lg sm:rounded-2xl object-contain"
              />
              <div className="text-center mt-4 sm:mt-6">
                <span className="text-accent text-xs font-semibold uppercase tracking-widest">
                  {filtered[lightboxIndex].category}
                </span>
                <h3 className="text-white text-lg sm:text-xl font-bold font-display mt-1">
                  {filtered[lightboxIndex].alt}
                </h3>
                <p className="text-white/50 text-sm mt-2">
                  {lightboxIndex + 1} / {filtered.length}
                </p>
              </div>
            </motion.div>
          </motion.div>
        )}
      </AnimatePresence>

      <Footer />
    </main>
  );
};

export default Gallery;
