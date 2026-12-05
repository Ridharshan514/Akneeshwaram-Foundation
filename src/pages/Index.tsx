import { useState, useEffect, useRef } from "react";
import { motion, AnimatePresence, useScroll, useTransform } from "framer-motion";
import { ChevronLeft, ChevronRight, Play, Pause, ArrowRight } from "lucide-react";
import { Link } from "react-router-dom";
import Header from "@/components/Header";
import Footer from "@/components/Footer";
import Ticker from "@/components/Ticker";
import StatCard from "@/components/StatCard";
import ProjectCard from "@/components/ProjectCard";
import CTASection from "@/components/CTASection";
import { FloatingParticles } from "@/components/animations/FloatingElements";
import { type BlogPost } from "@/data/blogPosts";
import { useContent } from "@/context/ContentContext";
import SEOHead from "@/components/SEOHead";

const fallbackHeroImages = [
  "/hero_bg_2.jpg",
  "/about_bg.jpg",
  "/hero_bg_3.jpg",
  "/activity_1.jpg",
];

const fallbackTaglines = [
  { text: "சுதந்திரக்காற்றை சுவாசிப்போம்", lang: "Tamil" },
  { text: "නිදහසේ මඳනල අත් විඳිමු", lang: "Sinhala" },
  { text: "Let us breathe the air of freedom", lang: "English" },
];

const fallbackStats = [
  { value: 50, label: "Villages Reached" },
  { value: 1200, label: "Active Volunteers" },
  { value: 5000, label: "Lives Impacted" },
  { value: 10, label: "Years of Service" },
];

const Index = () => {
  const { settings, stats: dynamicStats, blogPosts: dynamicBlogPosts } = useContent();

  const heroImages = (settings?.hero_images && settings.hero_images.length > 0)
    ? settings.hero_images
    : fallbackHeroImages;

  const taglines = (settings?.taglines && settings.taglines.length > 0)
    ? settings.taglines
    : fallbackTaglines;

  const stats = (dynamicStats && dynamicStats.length > 0)
    ? dynamicStats.map(s => ({ value: s.value, label: s.label_en }))
    : fallbackStats;

  // Use the first 6 published blog posts dynamically
  const featuredPosts = (dynamicBlogPosts && dynamicBlogPosts.length > 0)
    ? dynamicBlogPosts.slice(0, 6)
    : [];

  const [currentSlide, setCurrentSlide] = useState(0);
  const [isAutoPlaying, setIsAutoPlaying] = useState(true);
  const [touchStart, setTouchStart] = useState(0);
  const heroRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    if (!isAutoPlaying) return;
    const interval = setInterval(() => {
      setCurrentSlide((prev) => (prev + 1) % heroImages.length);
    }, 5000);
    return () => clearInterval(interval);
  }, [isAutoPlaying, heroImages.length]);

  const nextSlide = () => {
    setCurrentSlide((prev) => (prev + 1) % heroImages.length);
    setIsAutoPlaying(false);
  };

  const prevSlide = () => {
    setCurrentSlide((prev) => (prev - 1 + heroImages.length) % heroImages.length);
    setIsAutoPlaying(false);
  };

  const handleTouchStart = (e: React.TouchEvent) => {
    setTouchStart(e.touches[0].clientX);
  };

  const handleTouchEnd = (e: React.TouchEvent) => {
    const touchEnd = e.changedTouches[0].clientX;
    const diff = touchStart - touchEnd;
    if (Math.abs(diff) > 50) {
      if (diff > 0) nextSlide();
      else prevSlide();
    }
  };

  // Parallax for hero
  const { scrollY } = useScroll();
  const heroY = useTransform(scrollY, [0, 500], [0, 150]);
  const heroOpacity = useTransform(scrollY, [0, 400], [1, 0]);

  return (
    <main className="min-h-screen pb-16 lg:pb-0">
      <SEOHead
        title="Community, Education & Social Initiatives in Sri Lanka"
        description="Akneeswaram Foundation (அக்னீஸ்வரம் அறக்கட்டளை) empowers Sri Lankan communities through free O/L & A/L educational seminars, youth narcotics prevention street dramas, and social welfare."
        keywords="Akneeswaram Foundation, Akneeswaram, அக்னீஸ்வரம் அறக்கட்டளை, Sri Lanka charity, educational seminars Sri Lanka, youth awareness drama Sri Lanka, Trincomalee education, estate schools seminar"
        schema={{
          "@context": "https://schema.org",
          "@type": "WebSite",
          "@id": "https://akneeswaram.org/#website",
          url: "https://akneeswaram.org/",
          name: "Akneeswaram Foundation",
          description: "Empowering communities across Sri Lanka through free educational seminars, narcotics awareness, and social welfare.",
          inLanguage: ["en", "ta", "si"]
        }}
      />
      <Header />

      {/* Hero Section - Enhanced with parallax and advanced effects */}
      <section 
        ref={heroRef}
        className="relative h-[88svh] min-h-[520px] lg:h-[100svh] lg:min-h-[600px] overflow-hidden"
        onTouchStart={handleTouchStart}
        onTouchEnd={handleTouchEnd}
      >
        {/* Slides with parallax */}
        <AnimatePresence mode="wait">
          {heroImages.map((img, index) => (
            index === currentSlide && (
              <motion.div
                key={index}
                initial={{ opacity: 0, scale: 1.1 }}
                animate={{ opacity: 1, scale: 1 }}
                exit={{ opacity: 0, scale: 0.95 }}
                transition={{ duration: 1.2, ease: [0.25, 0.46, 0.45, 0.94] }}
                className="absolute inset-0"
                style={{ y: heroY }}
              >
                <img
                  src={img}
                  alt={`Hero ${index + 1}`}
                  className="w-full h-full object-cover object-[center_30%] sm:object-[center_35%] lg:object-center"
                  loading={index === 0 ? "eager" : "lazy"}
                />
              </motion.div>
            )
          ))}
        </AnimatePresence>

        {/* Floating particles in hero */}
        <div className="absolute inset-0 pointer-events-none z-[5]">
          <FloatingParticles count={10} />
        </div>

        {/* Gradient Overlays - Enhanced */}
        <div className="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-black/20 lg:from-black lg:via-black/50 lg:to-black/30" />
        <div className="absolute inset-0 bg-gradient-to-r from-black/50 to-transparent lg:from-black/40" />
        
        {/* Subtle vignette */}
        <div className="absolute inset-0" style={{ boxShadow: "inset 0 0 200px 50px rgba(0,0,0,0.3)" }} />

        {/* Hero Content - Enhanced with staggered animations */}
        <motion.div 
          className="absolute inset-0 flex flex-col items-center justify-center text-white text-center px-5 sm:px-6 z-10"
          style={{ opacity: heroOpacity }}
        >
          <motion.div
            initial={{ opacity: 0, y: 50 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 1, ease: [0.25, 0.46, 0.45, 0.94] }}
            className="max-w-4xl w-full"
          >
            {/* Eyebrow with glow */}
            <motion.span 
              className="inline-block px-4 py-1.5 sm:px-5 sm:py-2 rounded-full bg-white/10 backdrop-blur-md text-white/90 text-[10px] sm:text-xs lg:text-sm font-medium uppercase tracking-widest mb-4 sm:mb-6 border border-white/20"
              initial={{ opacity: 0, y: 20, scale: 0.9 }}
              animate={{ opacity: 1, y: 0, scale: 1 }}
              transition={{ delay: 0.3, type: "spring", stiffness: 100 }}
              whileHover={{ scale: 1.05, backgroundColor: "rgba(255,255,255,0.15)" }}
            >
              Empowering Communities Since 2015
            </motion.span>
            
            {/* Main Title with letter animation */}
            <motion.h1 
              className="text-[2.5rem] leading-[1.05] sm:text-5xl md:text-6xl lg:text-7xl font-extrabold tracking-tight font-display mb-5 sm:mb-8 relative"
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              transition={{ duration: 0.5, delay: 0.5 }}
            >
              <motion.span
                className="inline-block"
                style={{ 
                  textShadow: "0 4px 30px rgba(0,0,0,0.5), 0 0 60px rgba(241, 196, 15, 0.2)",
                }}
              >
                {"AKNEESHWARAM".split("").map((letter, i) => (
                  <motion.span
                    key={i}
                    className="inline-block"
                    initial={{ opacity: 0, y: 50, rotateX: -90 }}
                    animate={{ opacity: 1, y: 0, rotateX: 0 }}
                    transition={{ 
                      delay: 0.6 + i * 0.04,
                      duration: 0.5,
                      ease: [0.25, 0.46, 0.45, 0.94],
                    }}
                  >
                    {letter}
                  </motion.span>
                ))}
              </motion.span>
            </motion.h1>
            
            {/* Taglines with slide animation */}
            <div className="space-y-1.5 sm:space-y-2 mb-8 sm:mb-10">
              {taglines.map((tagline, index) => (
                <motion.p
                  key={index}
                  initial={{ opacity: 0, x: -30, filter: "blur(10px)" }}
                  animate={{ opacity: 1, x: 0, filter: "blur(0px)" }}
                  transition={{ delay: 1 + index * 0.15, duration: 0.6 }}
                  className="text-xs sm:text-sm md:text-base lg:text-lg font-light tracking-wide text-white/80"
                >
                  {tagline.text}
                </motion.p>
              ))}
            </div>

            {/* CTA Buttons with enhanced hover */}
            <motion.div 
              className="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center px-2 sm:px-0"
              initial={{ opacity: 0, y: 30 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ delay: 1.5, duration: 0.6 }}
            >
              <motion.a 
                href="/contact"
                className="btn-primary w-full sm:w-auto px-8 sm:px-10 py-3.5 sm:py-4 text-sm sm:text-base font-semibold text-center group"
                whileHover={{ scale: 1.03, boxShadow: "0 10px 40px -10px rgba(206, 17, 45, 0.6)" }}
                whileTap={{ scale: 0.98 }}
              >
                <span className="relative z-10">Join Our Mission</span>
              </motion.a>
              <motion.a 
                href="/about"
                className="btn-secondary w-full sm:w-auto px-8 sm:px-10 py-3.5 sm:py-4 text-sm sm:text-base font-semibold text-center"
                whileHover={{ scale: 1.03, boxShadow: "0 0 30px -5px rgba(255, 255, 255, 0.3)" }}
                whileTap={{ scale: 0.98 }}
              >
                Learn More
              </motion.a>
            </motion.div>
          </motion.div>
        </motion.div>


        {/* Slide Controls - Mobile optimized positioning */}
        <div className="absolute bottom-20 sm:bottom-8 left-0 right-0 z-20 px-4 sm:px-6">
          <div className="flex items-center justify-between max-w-md mx-auto">
            <motion.button
              onClick={prevSlide}
              className="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/10 backdrop-blur-md flex items-center justify-center text-white border border-white/20 hover:bg-white/20 transition-all active:scale-95"
              whileTap={{ scale: 0.9 }}
              aria-label="Previous slide"
            >
              <ChevronLeft className="w-4 h-4 sm:w-5 sm:h-5" />
            </motion.button>

            <div className="flex items-center gap-3 sm:gap-4">
              <div className="flex gap-1.5 sm:gap-2">
                {heroImages.map((_, index) => (
                  <button
                    key={index}
                    onClick={() => {
                      setCurrentSlide(index);
                      setIsAutoPlaying(false);
                    }}
                    className={`h-1.5 sm:h-2 rounded-full transition-all duration-300 ${
                      index === currentSlide ? "w-6 sm:w-8 bg-white" : "w-1.5 sm:w-2 bg-white/40 hover:bg-white/60"
                    }`}
                    aria-label={`Go to slide ${index + 1}`}
                  />
                ))}
              </div>
              <motion.button
                onClick={() => setIsAutoPlaying(!isAutoPlaying)}
                className="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white/10 backdrop-blur-md flex items-center justify-center text-white border border-white/20"
                whileTap={{ scale: 0.9 }}
                aria-label={isAutoPlaying ? "Pause slideshow" : "Play slideshow"}
              >
                {isAutoPlaying ? <Pause className="w-3 h-3 sm:w-4 sm:h-4" /> : <Play className="w-3 h-3 sm:w-4 sm:h-4" />}
              </motion.button>
            </div>

            <motion.button
              onClick={nextSlide}
              className="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/10 backdrop-blur-md flex items-center justify-center text-white border border-white/20 hover:bg-white/20 transition-all active:scale-95"
              whileTap={{ scale: 0.9 }}
              aria-label="Next slide"
            >
              <ChevronRight className="w-4 h-4 sm:w-5 sm:h-5" />
            </motion.button>
          </div>
        </div>
      </section>

      {/* Ticker */}
      <Ticker />

      {/* Mission Section - Mobile optimized */}
      <section className="py-12 sm:py-16 lg:py-28 bg-muted/50">
        <div className="container mx-auto px-5 sm:px-6">
          <div className="max-w-3xl mx-auto text-center">
            <motion.span 
              className="inline-block px-3 py-1 sm:px-4 sm:py-1.5 rounded-full bg-accent/15 text-accent-foreground text-[10px] sm:text-xs lg:text-sm font-semibold uppercase tracking-widest mb-4 sm:mb-5"
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
            >
              Our Mission
            </motion.span>
            <motion.h2 
              className="text-2xl sm:text-3xl lg:text-5xl font-bold text-foreground mb-4 sm:mb-6 font-display leading-tight"
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ delay: 0.1 }}
            >
              {settings?.mission_title || "Restoring Hope, Rebuilding Lives"}
            </motion.h2>
            <motion.p 
              className="text-sm sm:text-base lg:text-xl text-muted-foreground leading-relaxed"
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ delay: 0.2 }}
            >
              {settings?.mission_text || "To create a world where every individual has the opportunity to thrive. We are dedicated to breaking the cycle of poverty through sustainable development, education, and community empowerment."}
            </motion.p>
          </div>
        </div>
      </section>

      {/* Stats Section - Mobile optimized */}
      <section className="py-12 sm:py-16 lg:py-28 relative overflow-hidden">
        {/* Background */}
        <div 
          className="absolute inset-0 bg-cover bg-center"
          style={{ backgroundImage: `url(${heroImages[0]})` }}
        />
        <div className="absolute inset-0 bg-secondary/95 backdrop-blur-sm" />
        
        <div className="container mx-auto px-5 sm:px-6 relative z-10">
          <div className="text-center mb-8 sm:mb-12 lg:mb-16">
            <motion.span 
              className="inline-block px-3 py-1 sm:px-4 sm:py-1.5 rounded-full bg-white/10 text-white/90 text-[10px] sm:text-xs lg:text-sm font-semibold uppercase tracking-widest mb-4 sm:mb-5"
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
            >
              Our Impact
            </motion.span>
            <motion.h2 
              className="text-2xl sm:text-3xl lg:text-5xl font-bold text-white font-display"
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ delay: 0.1 }}
            >
              Numbers That Matter
            </motion.h2>
          </div>
          
          <div className="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-8">
            {stats.map((stat, index) => (
              <StatCard
                key={stat.label}
                value={stat.value}
                label={stat.label}
                delay={index * 100}
              />
            ))}
          </div>
        </div>
      </section>

      {/* Founder Note - Mobile optimized layout */}
      <section className="py-12 sm:py-16 lg:py-28">
        <div className="container mx-auto px-5 sm:px-6">
          <div className="grid lg:grid-cols-2 gap-8 sm:gap-10 lg:gap-16 items-center">
            <motion.div 
              className="order-2 lg:order-1"
              initial={{ opacity: 0, x: -40 }}
              whileInView={{ opacity: 1, x: 0 }}
              viewport={{ once: true }}
              transition={{ duration: 0.6 }}
            >
              <div className="relative">
                <img
                  src={settings?.founder_image || "/founder_new.jpg"}
                  alt={settings?.founder_name || "சுதானந்த சுவாமிகள்"}
                  className="rounded-2xl sm:rounded-3xl shadow-elevated w-full aspect-[4/3] object-cover"
                  loading="lazy"
                />
                {/* Decorative element - hidden on mobile */}
                <div className="hidden sm:block absolute -bottom-6 -right-6 w-24 sm:w-32 h-24 sm:h-32 bg-accent/20 rounded-2xl sm:rounded-3xl -z-10" />
              </div>
            </motion.div>
            
            <motion.div 
              className="order-1 lg:order-2"
              initial={{ opacity: 0, x: 40 }}
              whileInView={{ opacity: 1, x: 0 }}
              viewport={{ once: true }}
              transition={{ duration: 0.6, delay: 0.2 }}
            >
              <span className="inline-block px-3 py-1 sm:px-4 sm:py-1.5 rounded-full bg-accent/15 text-accent-foreground text-[10px] sm:text-xs lg:text-sm font-semibold uppercase tracking-widest mb-4 sm:mb-5">
                Leadership
              </span>
              <h2 className="text-xl sm:text-2xl lg:text-4xl font-bold text-foreground mb-4 sm:mb-6 font-display">
                A Note from Our Founder
              </h2>
              <blockquote className="relative">
                <div className="absolute -top-3 -left-1 sm:-top-4 sm:-left-2 text-4xl sm:text-6xl text-primary/20 font-display">"</div>
                <p className="text-muted-foreground text-sm sm:text-base lg:text-xl leading-relaxed italic pl-4 sm:pl-6 border-l-4 border-accent">
                  {settings?.founder_quote || "The strength of a nation lies not in its cities, but in the self-reliance of its villages. Akneeshwaram was born from a desire to see every child educated, every family healthy, and every community empowered."}
                </p>
              </blockquote>
              <div className="mt-4 sm:mt-6">
                <p className="font-display font-bold text-base sm:text-lg lg:text-xl text-foreground">
                  — {settings?.founder_name || "சுதானந்த சுவாமிகள்"}
                </p>
                <p className="text-primary font-medium text-xs sm:text-sm mt-0.5">
                  {settings?.founder_title || "நிறுவனர் & தலைவர், அக்னீஸ்வரம் அறக்கட்டளை"}
                </p>
              </div>
            </motion.div>
          </div>
        </div>
      </section>

      {/* Featured Stories & Recent Activities */}
      <section className="py-12 sm:py-16 lg:py-28 bg-muted/30">
        <div className="container mx-auto px-5 sm:px-6">
          <div className="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 sm:gap-6 mb-8 sm:mb-12 lg:mb-16">
            <div>
              <motion.span 
                className="inline-block px-3 py-1 sm:px-4 sm:py-1.5 rounded-full bg-primary/10 text-primary text-[10px] sm:text-xs lg:text-sm font-semibold uppercase tracking-widest mb-3 sm:mb-5"
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
              >
                Real Impact & Recent Activities
              </motion.span>
              <motion.h2 
                className="text-2xl sm:text-3xl lg:text-5xl font-bold text-foreground font-display"
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ delay: 0.1 }}
              >
                Featured Stories & Campaigns
              </motion.h2>
              <p className="text-muted-foreground text-sm sm:text-base mt-2 max-w-2xl">
                போதைப்பொருள் ஒழிப்பு விழிப்புணர்வு வீதி நாடகங்கள் மற்றும் மாணவர்களுக்கான இலவசக் கல்வி வழிகாட்டல் கருத்தரங்குகள்.
              </p>
            </div>
            <Link 
              to="/blog" 
              className="inline-flex items-center gap-2 text-primary font-semibold text-sm sm:text-base hover:gap-3 transition-all group shrink-0"
            >
              <span>View All Stories (அனைத்து செய்திகளும்)</span>
              <ArrowRight className="w-4 h-4 group-hover:translate-x-1 transition-transform" />
            </Link>
          </div>
          
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 lg:gap-8">
            {featuredPosts.map((post, index) => (
              <ProjectCard
                key={post.id}
                image={post.image}
                tag={post.category.split(' ')[0]}
                title={post.title}
                description={post.excerpt}
                date={post.date}
                link={`/blog/${post.id}`}
                buttonText="Read Full Story"
                isNew={index < 2}
                delay={index * 100}
              />
            ))}
          </div>

          <div className="text-center mt-10 sm:mt-14">
            <Link
              to="/blog"
              className="inline-flex items-center gap-2 px-6 sm:px-8 py-3 sm:py-3.5 rounded-full bg-primary text-primary-foreground font-semibold text-sm sm:text-base shadow-lg hover:shadow-xl hover:scale-105 transition-all"
            >
              <span>Explore All News & Articles (அனைத்து பதிவுகளும்)</span>
              <ArrowRight className="w-4 h-4" />
            </Link>
          </div>
        </div>
      </section>

      {/* CTA Section */}
      <CTASection />

      <Footer />
    </main>
  );
};

export default Index;
