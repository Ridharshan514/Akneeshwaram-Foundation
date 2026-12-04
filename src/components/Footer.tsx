import { Link } from "react-router-dom";
import { Facebook, Instagram, Twitter, Linkedin, MapPin, Phone, Mail, Heart, ArrowRight } from "lucide-react";
import { motion } from "framer-motion";
import NewsletterSignup from "./NewsletterSignup";

const socialLinks = [
  { icon: Facebook, href: "#", label: "Facebook" },
  { icon: Instagram, href: "#", label: "Instagram" },
  { icon: Twitter, href: "#", label: "Twitter" },
  { icon: Linkedin, href: "#", label: "LinkedIn" },
];

const quickLinks = [
  { href: "/about", label: "About Us" },
  { href: "/projects", label: "Our Projects" },
  { href: "/gallery", label: "Gallery" },
  { href: "/blog", label: "Blog" },
  { href: "/contact", label: "Contact" },
];

import { useContent } from "@/context/ContentContext";

const Footer = () => {
  const { settings } = useContent();
  const c = settings?.contact_details;

  return (
    <footer className="relative bg-secondary text-white pt-16 sm:pt-20 pb-24 lg:pb-10 overflow-hidden">
      {/* Decorative top border with gold accent */}
      <div className="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-accent to-transparent opacity-60" />
      
      {/* Subtle pattern overlay */}
      <div className="absolute inset-0 opacity-5">
        <div className="absolute inset-0" style={{
          backgroundImage: `radial-gradient(circle at 2px 2px, white 1px, transparent 0)`,
          backgroundSize: '40px 40px'
        }} />
      </div>

      <div className="container mx-auto px-5 sm:px-6 relative z-10">
        {/* Logo & Brand */}
        <motion.div 
          className="text-center mb-12 sm:mb-16"
          initial={{ opacity: 0, y: 20 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
        >
          <img src="/logo.png" alt="Akneeshwaram" className="h-14 sm:h-16 mx-auto mb-4" />
          <p className="text-primary-foreground/60 text-sm sm:text-base max-w-md mx-auto leading-relaxed">
            Empowering communities through sustainable development, education, and compassion.
          </p>
          
          {/* Gold accent divider */}
          <div className="flex items-center justify-center gap-3 mt-6">
            <div className="w-12 h-[1px] bg-gradient-to-r from-transparent to-accent/50" />
            <span className="text-accent">✦</span>
            <div className="w-12 h-[1px] bg-gradient-to-l from-transparent to-accent/50" />
          </div>
        </motion.div>

        {/* Footer Grid */}
        <div className="grid grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-10 mb-12 sm:mb-16">
          {/* Quick Links */}
          <div className="order-1">
            <h4 className="text-sm sm:text-base font-bold text-accent mb-5">
              Quick Links
            </h4>
            <ul className="space-y-3">
              {quickLinks.map((link) => (
                <li key={link.href}>
                  <Link 
                    to={link.href} 
                    className="text-primary-foreground/60 hover:text-accent text-sm transition-colors flex items-center gap-2 group"
                  >
                    <ArrowRight className="w-3 h-3 opacity-0 -ml-5 group-hover:opacity-100 group-hover:ml-0 transition-all" />
                    {link.label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          {/* Contact */}
          <div className="order-2">
            <h4 className="text-sm sm:text-base font-bold text-accent mb-5">
              Contact
            </h4>
            <div className="text-primary-foreground/60 text-sm space-y-3">
              <a href={`tel:${(c?.phone || "+94112345678").replace(/\s+/g, '')}`} className="flex items-start gap-3 hover:text-accent transition-colors group">
                <Phone className="w-4 h-4 mt-0.5 flex-shrink-0 text-accent/70 group-hover:text-accent" />
                <span>{c?.phone || "+94 11 234 5678"}</span>
              </a>
              <a href={`mailto:${c?.email || "hello@akneeshwaram.org"}`} className="flex items-start gap-3 hover:text-accent transition-colors group">
                <Mail className="w-4 h-4 mt-0.5 flex-shrink-0 text-accent/70 group-hover:text-accent" />
                <span>{c?.email || "hello@akneeshwaram.org"}</span>
              </a>
              <div className="flex items-start gap-3">
                <MapPin className="w-4 h-4 mt-0.5 flex-shrink-0 text-accent/70" />
                <span>{c?.address || "123 Independence Ave,\nColombo 07"}</span>
              </div>
            </div>
          </div>

          {/* Follow Us */}
          <div className="order-3">
            <h4 className="text-sm sm:text-base font-bold text-accent mb-5">
              Follow Us
            </h4>
            <div className="flex flex-wrap gap-2">
              {socialLinks.map((social) => {
                const Icon = social.icon;
                return (
                  <motion.a
                    key={social.label}
                    href={social.href}
                    className="w-10 h-10 rounded-full bg-primary-foreground/5 border border-primary-foreground/10 flex items-center justify-center text-primary-foreground/60 hover:bg-accent hover:border-accent hover:text-secondary transition-all"
                    whileHover={{ scale: 1.1, rotate: 5 }}
                    whileTap={{ scale: 0.95 }}
                    aria-label={social.label}
                  >
                    <Icon className="w-4 h-4" />
                  </motion.a>
                );
              })}
            </div>
          </div>

          {/* Newsletter Signup */}
          <div className="order-4">
            <NewsletterSignup variant="footer" />
          </div>
        </div>

        {/* Copyright */}
        <div className="text-center pt-8 border-t border-primary-foreground/10">
          <p className="text-primary-foreground/40 text-xs sm:text-sm">
            © 2025 Akneeshwaram Foundation. All rights reserved.
          </p>
        </div>
      </div>
    </footer>
  );
};

export default Footer;
