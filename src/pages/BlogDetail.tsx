import { useState, useEffect, useCallback } from "react";
import { useParams, Link, useNavigate } from "react-router-dom";
import { motion, AnimatePresence } from "framer-motion";
import {
  Calendar,
  Clock,
  ArrowLeft,
  User,
  Share2,
  Facebook,
  Twitter,
  Linkedin,
  Camera,
  ZoomIn,
  X,
  ChevronLeft,
  ChevronRight,
} from "lucide-react";
import Header from "@/components/Header";
import Footer from "@/components/Footer";
import CTASection from "@/components/CTASection";
import SEOHead from "@/components/SEOHead";

import { blogPosts as fallbackBlogPosts } from "@/data/blogPosts";
import { useContent } from "@/context/ContentContext";
import { sanitizeHtml } from "@/lib/sanitizeHtml";

const getSafeIsoDate = (d?: string): string => {
  if (!d) return "2024-01-01";
  try {
    const parsed = new Date(d);
    if (!isNaN(parsed.getTime())) {
      return parsed.toISOString().split("T")[0];
    }
  } catch {
    // Localized Tamil dates are not ISO-parseable; fall through to year extraction.
  }
  const match = String(d).match(/\b(20\d\d)\b/);
  if (match) return `${match[1]}-01-01`;
  return "2024-01-01";
};

const BlogDetail = () => {
  const { id } = useParams();
  const navigate = useNavigate();
  const { blogPosts: dynamicBlogPosts } = useContent();

  const posts = (dynamicBlogPosts && dynamicBlogPosts.length > 0)
    ? dynamicBlogPosts
    : fallbackBlogPosts;

  const post = posts.find((p) => p.id === Number(id)) || posts.find((p) => p.slug === id);

  const [activeLightboxIndex, setActiveLightboxIndex] = useState<number | null>(null);

  const gallery = post?.gallery || [];

  const handlePrev = useCallback(() => {
    if (activeLightboxIndex === null || gallery.length === 0) return;
    setActiveLightboxIndex((prev) => (prev! === 0 ? gallery.length - 1 : prev! - 1));
  }, [activeLightboxIndex, gallery.length]);

  const handleNext = useCallback(() => {
    if (activeLightboxIndex === null || gallery.length === 0) return;
    setActiveLightboxIndex((prev) => (prev! === gallery.length - 1 ? 0 : prev! + 1));
  }, [activeLightboxIndex, gallery.length]);

  const handleClose = useCallback(() => {
    setActiveLightboxIndex(null);
  }, []);

  useEffect(() => {
    const handleKeyDown = (e: KeyboardEvent) => {
      if (activeLightboxIndex === null) return;
      if (e.key === "Escape") handleClose();
      if (e.key === "ArrowLeft") handlePrev();
      if (e.key === "ArrowRight") handleNext();
    };

    if (activeLightboxIndex !== null) {
      document.body.style.overflow = "hidden";
      window.addEventListener("keydown", handleKeyDown);
    } else {
      document.body.style.overflow = "auto";
    }

    return () => {
      document.body.style.overflow = "auto";
      window.removeEventListener("keydown", handleKeyDown);
    };
  }, [activeLightboxIndex, handleClose, handleNext, handlePrev]);

  useEffect(() => {
    window.scrollTo({
      top: 0,
      left: 0,
      behavior: "instant",
    });
  }, [id]);

  if (!post) {
    return (
      <main className="min-h-screen pb-16 lg:pb-0">
        <Header />
        <div className="container mx-auto px-5 sm:px-6 py-20 text-center">
          <h1 className="text-2xl font-bold mb-4">Post Not Found</h1>
          <p className="text-muted-foreground mb-6">The blog post you're looking for doesn't exist.</p>
          <Link to="/blog" className="btn-primary px-6 py-3">
            Back to Blog
          </Link>
        </div>
        <Footer />
      </main>
    );
  }

  const relatedPosts = posts
    .filter((p) => p.category === post.category && p.id !== post.id)
    .slice(0, 2);

  const postUrl = `https://akneeswaram.org/blog/${post.slug || post.id}`;
  const rawPostImg = post.image || post.featured_image || "/hero_bg_2.jpg";
  const postImage = rawPostImg.startsWith("http")
    ? rawPostImg
    : `https://akneeswaram.org${rawPostImg.startsWith("/") ? "" : "/"}${rawPostImg}`;

  return (
    <main className="min-h-screen pb-16 lg:pb-0 bg-background">
      <SEOHead
        title={`${post.title} | Akneeswaram Foundation`}
        description={post.excerpt || `${post.title} - Official update from Akneeswaram Foundation.`}
        keywords={`${post.category || "Community Service"}, Akneeswaram Foundation, ${post.location || "Sri Lanka"}, ${post.title}`}
        canonicalUrl={`/blog/${post.slug || post.id}`}
        ogImage={postImage}
        ogType="article"
        schema={{
          "@context": "https://schema.org",
          "@graph": [
            {
              "@type": "Article",
              "@id": `${postUrl}#article`,
              "headline": post.title,
              "description": post.excerpt || post.title,
              "image": postImage,
              "datePublished": getSafeIsoDate(post.date),
              "dateModified": getSafeIsoDate(post.date),
              "author": {
                "@type": "Person",
                "name": post.author || "Akneeswaram Foundation"
              },
              "publisher": {
                "@type": "NGO",
                "name": "Akneeswaram Foundation",
                "url": "https://akneeswaram.org",
                "logo": {
                  "@type": "ImageObject",
                  "url": "https://akneeswaram.org/logo.png"
                }
              },
              "mainEntityOfPage": {
                "@type": "WebPage",
                "@id": postUrl
              }
            },
            {
              "@type": "BreadcrumbList",
              "itemListElement": [
                {
                  "@type": "ListItem",
                  "position": 1,
                  "name": "Home",
                  "item": "https://akneeswaram.org/"
                },
                {
                  "@type": "ListItem",
                  "position": 2,
                  "name": "Blog",
                  "item": "https://akneeswaram.org/blog"
                },
                {
                  "@type": "ListItem",
                  "position": 3,
                  "name": post.title,
                  "item": postUrl
                }
              ]
            }
          ]
        }}
      />
      <Header variant="solid" />

      {/* Article Header & Navigation */}
      <section className="pt-24 sm:pt-28 pb-6 bg-muted/20 border-b border-border/40">
        <div className="container mx-auto px-5 sm:px-6">
          <div className="max-w-4xl mx-auto">
            {/* Back Button */}
            <motion.button
              onClick={() => navigate(-1)}
              className="inline-flex items-center gap-2 px-4 py-2 mb-6 rounded-full bg-secondary/80 text-secondary-foreground hover:bg-secondary transition-all text-sm font-medium border border-border/50"
              whileHover={{ x: -4 }}
              whileTap={{ scale: 0.95 }}
            >
              <ArrowLeft className="w-4 h-4" />
              <span>Back to Articles</span>
            </motion.button>

            {/* Category */}
            <div>
              <span className="inline-block px-3.5 py-1 rounded-full bg-primary/10 text-primary border border-primary/20 text-xs font-bold uppercase tracking-wider mb-4">
                {post.category}
              </span>
            </div>

            {/* Title */}
            <h1 className="text-2xl sm:text-3xl lg:text-4xl font-bold text-foreground font-display leading-tight mb-5">
              {post.title}
            </h1>

            {/* Meta */}
            <div className="flex flex-wrap items-center gap-4 sm:gap-6 text-muted-foreground text-sm">
              <span className="flex items-center gap-2">
                <User className="w-4 h-4 text-primary" />
                {post.author}
              </span>
              <span className="flex items-center gap-2">
                <Calendar className="w-4 h-4 text-primary" />
                {post.date}
              </span>
              <span className="flex items-center gap-2">
                <Clock className="w-4 h-4 text-primary" />
                {post.readTime} read
              </span>
            </div>
          </div>
        </div>
      </section>

      {/* Article Content & Full Image */}
      <article className="py-8 sm:py-12">
        <div className="container mx-auto px-5 sm:px-6">
          <div className="max-w-4xl mx-auto">
            {/* Full Featured Image - Prominently Displayed Without Cropping */}
            <motion.div
              className="mb-10 rounded-2xl overflow-hidden shadow-2xl border border-border/80 bg-slate-900/5 flex justify-center items-center"
              initial={{ opacity: 0, y: 15 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ delay: 0.15 }}
            >
              <img
                src={post.image || post.featured_image || "/placeholder.svg"}
                alt={post.title}
                className="w-full max-h-[85vh] object-contain rounded-2xl"
              />
            </motion.div>

            {/* Content */}
            <motion.div
              className="prose prose-lg max-w-none 
                prose-headings:font-display prose-headings:text-foreground prose-headings:font-bold
                prose-h2:text-xl prose-h2:sm:text-2xl prose-h2:mt-8 prose-h2:mb-4
                prose-p:text-muted-foreground prose-p:leading-relaxed prose-p:mb-4
                prose-strong:text-foreground"
              initial={{ opacity: 0, y: 20 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ delay: 0.3 }}
              dangerouslySetInnerHTML={{ __html: sanitizeHtml(post.content || post.content_html || "") }}
            />

            {/* Event Photo Gallery */}
            {gallery.length > 0 && (
              <motion.section
                className="mt-12 pt-10 border-t border-border/80"
                initial={{ opacity: 0, y: 20 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ delay: 0.35 }}
              >
                <div className="flex flex-wrap items-center justify-between gap-3 mb-6">
                  <div className="flex items-center gap-3">
                    <div className="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
                      <Camera className="w-5 h-5" />
                    </div>
                    <div>
                      <h2 className="text-xl sm:text-2xl font-bold text-foreground font-display">
                        நிகழ்வு புகைப்படங்கள் (Event Gallery)
                      </h2>
                      <p className="text-xs sm:text-sm text-muted-foreground">
                        கிளிக் செய்து பெரிதாக்கிப் பார்வையிடலாம் (Click any photo to enlarge)
                      </p>
                    </div>
                  </div>
                  <span className="px-3.5 py-1 rounded-full bg-secondary text-secondary-foreground text-xs font-semibold border border-border">
                    {gallery.length} Photos
                  </span>
                </div>

                {/* Responsive Photo Grid */}
                <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 sm:gap-4">
                  {gallery.map((imgSrc, idx) => (
                    <motion.div
                      key={idx}
                      onClick={() => setActiveLightboxIndex(idx)}
                      className="group relative aspect-[4/3] rounded-xl overflow-hidden cursor-pointer bg-muted/40 border border-border/60 shadow-sm hover:shadow-md transition-all"
                      whileHover={{ scale: 1.02 }}
                      whileTap={{ scale: 0.98 }}
                    >
                      <img
                        src={imgSrc}
                        alt={`${post.title} - photo ${idx + 1}`}
                        loading="lazy"
                        className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-108"
                      />
                      <div className="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center text-white">
                        <div className="p-2.5 rounded-full bg-white/20 backdrop-blur-sm shadow-md">
                          <ZoomIn className="w-5 h-5" />
                        </div>
                      </div>
                      <span className="absolute bottom-1.5 right-1.5 px-2 py-0.5 rounded bg-black/60 backdrop-blur-sm text-white text-[10px] font-medium pointer-events-none">
                        {idx + 1}
                      </span>
                    </motion.div>
                  ))}
                </div>
              </motion.section>
            )}

            {/* Share */}
            <motion.div
              className="flex items-center gap-4 mt-10 pt-8 border-t border-border"
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              transition={{ delay: 0.4 }}
            >
              <span className="flex items-center gap-2 text-sm font-medium text-foreground">
                <Share2 className="w-4 h-4" />
                Share:
              </span>
              <div className="flex gap-2">
                {[Facebook, Twitter, Linkedin].map((Icon, i) => (
                  <motion.a
                    key={i}
                    href="#"
                    className="w-9 h-9 rounded-full bg-muted flex items-center justify-center text-muted-foreground hover:bg-primary hover:text-primary-foreground transition-colors"
                    whileHover={{ scale: 1.1 }}
                    whileTap={{ scale: 0.95 }}
                  >
                    <Icon className="w-4 h-4" />
                  </motion.a>
                ))}
              </div>
            </motion.div>
          </div>
        </div>
      </article>

      {/* Related Posts */}
      {relatedPosts.length > 0 && (
        <section className="py-10 sm:py-14 lg:py-16 bg-muted/30">
          <div className="container mx-auto px-5 sm:px-6">
            <h2 className="text-xl sm:text-2xl font-bold text-foreground font-display mb-6 sm:mb-8">
              Related Articles
            </h2>
            <div className="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
              {relatedPosts.map((relatedPost) => (
                <Link
                  key={relatedPost.id}
                  to={`/blog/${relatedPost.id}`}
                  className="group bg-card rounded-xl sm:rounded-2xl overflow-hidden shadow-soft border border-border/50 flex flex-col sm:flex-row"
                >
                  <div className="sm:w-1/3 aspect-video sm:aspect-square overflow-hidden">
                    <img
                      src={relatedPost.image}
                      alt={relatedPost.title}
                      className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    />
                  </div>
                  <div className="p-4 sm:p-5 flex-1 flex flex-col justify-center">
                    <span className="text-xs text-primary font-semibold uppercase tracking-wider mb-1">
                      {relatedPost.category}
                    </span>
                    <h3 className="text-sm sm:text-base font-bold text-card-foreground font-display group-hover:text-primary transition-colors line-clamp-2">
                      {relatedPost.title}
                    </h3>
                    <p className="text-xs text-muted-foreground mt-1">{relatedPost.readTime} read</p>
                  </div>
                </Link>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* Interactive Click-to-Enlarge Lightbox Modal */}
      <AnimatePresence>
        {activeLightboxIndex !== null && gallery.length > 0 && (
          <motion.div
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            transition={{ duration: 0.2 }}
            className="fixed inset-0 z-50 flex items-center justify-center bg-black/92 backdrop-blur-md p-4 sm:p-6 select-none"
            onClick={handleClose}
          >
            {/* Top Bar: Counter & Close */}
            <div
              className="absolute top-4 inset-x-4 sm:inset-x-8 flex items-center justify-between text-white z-20"
              onClick={(e) => e.stopPropagation()}
            >
              <div className="px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md text-sm font-medium tracking-wide border border-white/15">
                {activeLightboxIndex + 1} / {gallery.length}
              </div>
              <button
                onClick={handleClose}
                aria-label="Close Lightbox"
                className="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 active:scale-95 transition-all flex items-center justify-center text-white border border-white/15 cursor-pointer"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            {/* Prev Button */}
            {gallery.length > 1 && (
              <button
                onClick={(e) => {
                  e.stopPropagation();
                  handlePrev();
                }}
                aria-label="Previous photo"
                className="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 active:scale-95 text-white flex items-center justify-center backdrop-blur-md transition-all border border-white/15 cursor-pointer"
              >
                <ChevronLeft className="w-6 h-6" />
              </button>
            )}

            {/* Next Button */}
            {gallery.length > 1 && (
              <button
                onClick={(e) => {
                  e.stopPropagation();
                  handleNext();
                }}
                aria-label="Next photo"
                className="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 active:scale-95 text-white flex items-center justify-center backdrop-blur-md transition-all border border-white/15 cursor-pointer"
              >
                <ChevronRight className="w-6 h-6" />
              </button>
            )}

            {/* Main Lightbox Image */}
            <motion.div
              key={activeLightboxIndex}
              initial={{ scale: 0.95, opacity: 0 }}
              animate={{ scale: 1, opacity: 1 }}
              exit={{ scale: 0.95, opacity: 0 }}
              transition={{ duration: 0.2 }}
              className="relative max-w-[92vw] max-h-[85vh] flex items-center justify-center"
              onClick={(e) => e.stopPropagation()}
            >
              <img
                src={gallery[activeLightboxIndex]}
                alt={`${post.title} enlarged - ${activeLightboxIndex + 1}`}
                className="max-w-full max-h-[85vh] object-contain rounded-lg shadow-2xl border border-white/10"
              />
            </motion.div>
          </motion.div>
        )}
      </AnimatePresence>

      <CTASection />
      <Footer />
    </main>
  );
};

export default BlogDetail;
