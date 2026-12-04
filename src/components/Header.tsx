import { useState, useEffect } from "react";
import { Link, useLocation } from "react-router-dom";
import { Menu, X, Home, Info, Briefcase, FileText, Phone, Heart, Image } from "lucide-react";
import { motion, AnimatePresence } from "framer-motion";

import { useContent } from "@/context/ContentContext";

const defaultNavLinks = [
  { href: "/", label: "Home", icon: Home },
  { href: "/about", label: "About", icon: Info },
  { href: "/projects", label: "Projects", icon: Briefcase },
  { href: "/gallery", label: "Gallery", icon: Image },
  { href: "/blog", label: "Blog", icon: FileText },
  { href: "/contact", label: "Contact", icon: Phone },
];

interface HeaderProps {
  variant?: "transparent" | "solid";
}

const Header = ({ variant }: HeaderProps = {}) => {
  const { settings } = useContent();
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
  const [isScrolled, setIsScrolled] = useState(false);
  const location = useLocation();

  const navLinks = settings?.nav_menu?.length
    ? settings.nav_menu
        .filter((item) => item.visible !== false)
        .map((item) => {
          const match = defaultNavLinks.find((d) => d.href === item.href);
          return { href: item.href, label: item.label, icon: match ? match.icon : Home };
        })
    : defaultNavLinks;

  const banner = settings?.announcement_banner;

  // Pages with light backgrounds (like blog detail) need a solid, legible navbar
  const isLightPage = variant === "solid" || (location.pathname.startsWith("/blog/") && location.pathname !== "/blog");
  const showSolidNav = isScrolled || isLightPage;

  useEffect(() => {
    const handleScroll = () => {
      setIsScrolled(window.scrollY > 20);
    };
    window.addEventListener("scroll", handleScroll, { passive: true });
    return () => window.removeEventListener("scroll", handleScroll);
  }, []);

  useEffect(() => {
    setIsMobileMenuOpen(false);
  }, [location.pathname]);

  useEffect(() => {
    if (isMobileMenuOpen) {
      document.body.style.overflow = 'hidden';
    } else {
      document.body.style.overflow = '';
    }
    return () => {
      document.body.style.overflow = '';
    };
  }, [isMobileMenuOpen]);

  return (
    <>
      {/* Sitewide Announcement Banner */}
      {banner?.enabled && (
        <div 
          className="fixed top-0 left-0 right-0 z-[60] text-center px-4 py-1.5 text-xs font-semibold flex items-center justify-center gap-3 shadow-md"
          style={{ backgroundColor: banner.bg_color || "#ce112d", color: banner.text_color || "#ffffff" }}
        >
          <span>{banner.text}</span>
          {banner.link && (
            <a href={banner.link} className="underline hover:opacity-80 font-bold ml-1">
              Learn More &rarr;
            </a>
          )}
        </div>
      )}

      {/* Main Header with glassmorphism */}
      <motion.header 
        className={`fixed left-0 right-0 z-50 transition-all duration-500 ${
          banner?.enabled ? "top-7" : "top-0"
        } ${
          showSolidNav 
            ? "bg-background/95 backdrop-blur-xl shadow-md py-2 border-b border-border" 
            : "bg-transparent py-3 md:py-4"
        }`}
        initial={{ y: -100 }}
        animate={{ y: 0 }}
        transition={{ duration: 0.6, ease: [0.25, 0.46, 0.45, 0.94] }}
      >
        <div className="container mx-auto px-4">
          <div className="flex items-center justify-between">
            {/* Logo */}
            <Link to="/" className="flex items-center gap-2 z-50">
              <motion.img 
                src="/logo_header.png" 
                alt="Akneeshwaram" 
                className="h-10 md:h-12"
                whileTap={{ scale: 0.95 }}
              />
            </Link>

            {/* Desktop Navigation */}
            <nav className="hidden lg:flex items-center gap-1">
              {navLinks.map((link) => (
                <Link
                  key={link.href}
                  to={link.href}
                  className={`relative px-4 py-2 text-sm font-medium transition-all rounded-full ${
                    location.pathname === link.href
                      ? "text-primary"
                      : showSolidNav ? "text-foreground/80 hover:text-primary font-semibold" : "text-white/90 hover:text-white"
                  }`}
                >
                  {link.label}
                  {location.pathname === link.href && (
                    <>
                      <motion.div
                        layoutId="activeNav"
                        className="absolute inset-0 bg-primary/10 rounded-full -z-10"
                        transition={{ type: "spring", bounce: 0.2, duration: 0.6 }}
                      />
                      {/* Gold accent underline */}
                      <motion.div
                        layoutId="activeNavUnderline"
                        className="absolute -bottom-0.5 left-1/2 -translate-x-1/2 w-4 h-0.5 bg-accent rounded-full"
                        transition={{ type: "spring", bounce: 0.2, duration: 0.6 }}
                      />
                    </>
                  )}
                </Link>
              ))}
            </nav>

            {/* Desktop CTA */}
            <motion.button 
              className="hidden lg:flex items-center gap-2 btn-primary text-sm"
              whileHover={{ scale: 1.05 }}
              whileTap={{ scale: 0.95 }}
            >
              <Heart className="w-4 h-4" />
              Join Us
            </motion.button>

            {/* Mobile Menu Button */}
            <motion.button
              onClick={() => setIsMobileMenuOpen(true)}
              className={`lg:hidden p-2.5 rounded-full transition-colors ${
                showSolidNav ? "text-foreground bg-muted hover:bg-muted/80" : "text-white bg-white/10"
              }`}
              whileTap={{ scale: 0.9 }}
              aria-label="Open menu"
            >
              <Menu className="w-5 h-5" />
            </motion.button>
          </div>
        </div>
      </motion.header>

      {/* Mobile Full-screen Menu */}
      <AnimatePresence>
        {isMobileMenuOpen && (
          <>
            {/* Backdrop */}
            <motion.div
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              exit={{ opacity: 0 }}
              onClick={() => setIsMobileMenuOpen(false)}
              className="fixed inset-0 bg-secondary/80 backdrop-blur-md z-50 lg:hidden"
            />

            {/* Menu Panel */}
            <motion.div
              initial={{ x: "100%" }}
              animate={{ x: 0 }}
              exit={{ x: "100%" }}
              transition={{ type: "spring", damping: 30, stiffness: 300 }}
              className="fixed top-0 right-0 bottom-0 w-[85%] max-w-sm bg-background z-50 lg:hidden flex flex-col shadow-2xl"
            >
              {/* Close Button */}
              <div className="flex items-center justify-between p-4 border-b border-border">
                <span className="font-display font-bold text-lg text-foreground">Menu</span>
                <motion.button
                  onClick={() => setIsMobileMenuOpen(false)}
                  className="p-2 rounded-full bg-muted text-muted-foreground hover:text-primary transition-colors"
                  whileTap={{ scale: 0.9 }}
                  aria-label="Close menu"
                >
                  <X className="w-5 h-5" />
                </motion.button>
              </div>

              {/* Navigation Links */}
              <nav className="flex-1 overflow-y-auto py-4 px-3">
                {navLinks.map((link, index) => {
                  const Icon = link.icon;
                  const isActive = location.pathname === link.href;
                  return (
                    <motion.div
                      key={link.href}
                      initial={{ opacity: 0, x: 20 }}
                      animate={{ opacity: 1, x: 0 }}
                      transition={{ delay: index * 0.05 }}
                    >
                      <Link
                        to={link.href}
                        onClick={() => setIsMobileMenuOpen(false)}
                        className={`flex items-center gap-4 px-4 py-4 rounded-2xl mb-2 transition-all active:scale-[0.98] ${
                          isActive
                            ? "bg-primary text-primary-foreground shadow-lg"
                            : "text-foreground hover:bg-muted"
                        }`}
                      >
                        <div className={`w-10 h-10 rounded-xl flex items-center justify-center ${
                          isActive ? "bg-white/20" : "bg-primary/10"
                        }`}>
                          <Icon className={`w-5 h-5 ${isActive ? "text-white" : "text-primary"}`} />
                        </div>
                        <span className="text-base font-semibold">{link.label}</span>
                        {isActive && (
                          <div className="ml-auto w-2 h-2 rounded-full bg-accent" />
                        )}
                      </Link>
                    </motion.div>
                  );
                })}
              </nav>

              {/* CTA Button */}
              <div className="p-4 border-t border-border">
                <motion.button 
                  className="btn-primary w-full py-4 text-base font-bold flex items-center justify-center gap-2"
                  whileTap={{ scale: 0.98 }}
                >
                  <Heart className="w-5 h-5" />
                  Join With Us
                </motion.button>
              </div>
            </motion.div>
          </>
        )}
      </AnimatePresence>

      {/* Bottom Navigation for Mobile */}
      <nav className="fixed bottom-0 left-0 right-0 z-40 lg:hidden bg-background/95 backdrop-blur-lg border-t border-border safe-area-bottom">
        <div className="flex items-center justify-around py-2 px-2">
          {navLinks.slice(0, 5).map((link) => {
            const Icon = link.icon;
            const isActive = location.pathname === link.href;
            return (
              <Link
                key={link.href}
                to={link.href}
                className={`flex flex-col items-center gap-1 px-3 py-2 rounded-xl transition-all min-w-[60px] ${
                  isActive ? "text-primary" : "text-muted-foreground"
                }`}
              >
                <motion.div
                  whileTap={{ scale: 0.85 }}
                  className={`relative p-1.5 rounded-xl transition-colors ${isActive ? "bg-primary/10" : ""}`}
                >
                  <Icon className="w-5 h-5" />
                  {isActive && (
                    <motion.div 
                      layoutId="bottomNavIndicator"
                      className="absolute -bottom-1 left-1/2 -translate-x-1/2 w-1 h-1 rounded-full bg-accent"
                    />
                  )}
                </motion.div>
                <span className="text-[10px] font-medium">{link.label}</span>
              </Link>
            );
          })}
        </div>
      </nav>
    </>
  );
};

export default Header;
