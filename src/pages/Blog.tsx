import { useState, useMemo } from "react";
import { motion } from "framer-motion";
import { Calendar, Clock, ArrowRight, User } from "lucide-react";
import { Link } from "react-router-dom";
import Header from "@/components/Header";
import Footer from "@/components/Footer";
import PageHeader from "@/components/PageHeader";
import SEOHead from "@/components/SEOHead";

import { blogPosts as fallbackBlogPosts, categories } from "@/data/blogPosts";
import { useContent } from "@/context/ContentContext";

const Blog = () => {
  const { blogPosts: dynamicBlogPosts } = useContent();
  const [activeCategory, setActiveCategory] = useState("All");

  const posts = (dynamicBlogPosts && dynamicBlogPosts.length > 0)
    ? dynamicBlogPosts
    : fallbackBlogPosts;

  const filteredPosts = useMemo(() => {
    if (activeCategory === "All") return posts;
    return posts.filter((post) => post.category === activeCategory);
  }, [activeCategory, posts]);

  return (
    <main className="min-h-screen pb-16 lg:pb-0">
      <SEOHead
        title="News, Activities & Seminar Reports | Akneeswaram Foundation"
        description="Official updates, educational seminar reports, youth anti-narcotics campaigns, and cultural community work organized across Sri Lanka by Akneeswaram Foundation."
        keywords="Akneeswaram Foundation news, educational seminars Sri Lanka, youth awareness drama, school donations, community service reports, அக்னீஸ்வரம் அறக்கட்டளை"
        canonicalUrl="/blog"
        schema={{
          "@context": "https://schema.org",
          "@type": "Blog",
          "name": "Akneeswaram Foundation Activity & Community News",
          "url": "https://akneeswaram.org/blog",
          "description": "Reports and stories of educational seminars, drug awareness campaigns, school support, and community development across Sri Lanka.",
          "publisher": {
            "@type": "NGO",
            "name": "Akneeswaram Foundation",
            "url": "https://akneeswaram.org"
          }
        }}
      />
      <Header />

      <PageHeader
        title="Our Blog"
        subtitle="Stories of impact and inspiration"
        backgroundImage="/hero_bg_2.jpg"
      />

      {/* Blog Section - Mobile optimized */}
      <section className="py-10 sm:py-14 lg:py-20">
        <div className="container mx-auto px-5 sm:px-6">
          {/* Categories - Horizontal Scroll on Mobile */}
          <div className="-mx-5 sm:-mx-0 px-5 sm:px-0 overflow-x-auto scrollbar-hide mb-6 sm:mb-8 lg:mb-12">
            <div className="flex gap-2 sm:gap-3 w-max sm:w-auto sm:justify-center sm:flex-wrap pb-2">
              {categories.map((category) => (
                <motion.button
                  key={category}
                  onClick={() => setActiveCategory(category)}
                  className={`px-3 sm:px-4 lg:px-5 py-1.5 sm:py-2 lg:py-2.5 rounded-full text-xs sm:text-sm font-medium whitespace-nowrap transition-all ${
                    activeCategory === category
                      ? "bg-primary text-primary-foreground"
                      : "bg-muted text-muted-foreground hover:bg-primary/10 hover:text-primary"
                  }`}
                  whileTap={{ scale: 0.95 }}
                >
                  {category}
                </motion.button>
              ))}
            </div>
          </div>

          {/* Blog Grid - Mobile optimized */}
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 lg:gap-8">
            {filteredPosts.length === 0 ? (
              <div className="col-span-full text-center py-12">
                <p className="text-muted-foreground">No articles found in this category.</p>
              </div>
            ) : (
              filteredPosts.map((post, index) => (
                <motion.article
                  key={post.id}
                  className="bg-card rounded-xl sm:rounded-2xl lg:rounded-3xl overflow-hidden shadow-soft border border-border/50 group flex flex-col"
                  initial={{ opacity: 0, y: 30 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true }}
                  transition={{ delay: index * 0.08 }}
                  whileHover={{ y: -8 }}
                >
                  {/* Image Link */}
                  <Link to={`/blog/${post.id}`} className="block relative aspect-[16/10] overflow-hidden cursor-pointer">
                    <img
                      src={post.image}
                      alt={post.title}
                      className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                      loading="lazy"
                    />
                    <div className="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent" />
                    <span className="absolute top-3 left-3 px-2.5 py-1 sm:px-3 sm:py-1.5 text-[10px] sm:text-xs font-bold uppercase tracking-wider rounded-full bg-primary text-primary-foreground">
                      {post.category}
                    </span>
                  </Link>

                  {/* Content */}
                  <div className="p-4 sm:p-5 lg:p-6 flex-1 flex flex-col">
                    {/* Meta */}
                    <div className="flex flex-wrap items-center gap-2 sm:gap-3 text-muted-foreground text-[10px] sm:text-xs lg:text-sm mb-2 sm:mb-3">
                      <span className="flex items-center gap-1">
                        <User className="w-3 h-3 sm:w-3.5 sm:h-3.5" />
                        {post.author}
                      </span>
                      <span className="flex items-center gap-1">
                        <Calendar className="w-3 h-3 sm:w-3.5 sm:h-3.5" />
                        {post.date}
                      </span>
                      <span className="flex items-center gap-1">
                        <Clock className="w-3 h-3 sm:w-3.5 sm:h-3.5" />
                        {post.readTime}
                      </span>
                    </div>

                    {/* Title Link */}
                    <Link to={`/blog/${post.id}`} className="block cursor-pointer">
                      <h3 className="text-sm sm:text-base lg:text-xl font-bold text-card-foreground font-display mb-1.5 sm:mb-2 group-hover:text-primary transition-colors line-clamp-2">
                        {post.title}
                      </h3>
                    </Link>

                    {/* Excerpt Link */}
                    <Link to={`/blog/${post.id}`} className="block cursor-pointer flex-1">
                      <p className="text-muted-foreground text-xs sm:text-sm leading-relaxed line-clamp-2 mb-3 sm:mb-4">
                        {post.excerpt}
                      </p>
                    </Link>

                    {/* Read More Link */}
                    <div className="mt-auto pt-2">
                      <Link
                        to={`/blog/${post.id}`}
                        className="inline-flex items-center text-primary font-semibold text-xs sm:text-sm group/link"
                      >
                        <span className="group-hover/link:mr-2 transition-all">Read More</span>
                        <ArrowRight className="ml-1 w-3.5 h-3.5 sm:w-4 sm:h-4 group-hover/link:translate-x-1 transition-transform" />
                      </Link>
                    </div>
                  </div>
                </motion.article>
              ))
            )}
          </div>

          {/* Load More - Mobile optimized */}
          <div className="text-center mt-6 sm:mt-8 lg:mt-12">
            <motion.button 
              className="px-6 sm:px-8 py-2.5 sm:py-3 rounded-full border-2 border-primary text-primary text-sm sm:text-base font-semibold hover:bg-primary hover:text-primary-foreground transition-all"
              whileHover={{ scale: 1.05 }}
              whileTap={{ scale: 0.95 }}
            >
              Load More Articles
            </motion.button>
          </div>
        </div>
      </section>

      <Footer />
    </main>
  );
};

export default Blog;
