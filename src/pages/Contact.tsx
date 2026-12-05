import { useState } from "react";
import { motion } from "framer-motion";
import Header from "@/components/Header";
import Footer from "@/components/Footer";
import PageHeader from "@/components/PageHeader";
import SEOHead from "@/components/SEOHead";
import { Mail, Phone, MapPin, Send, Clock } from "lucide-react";
import { useToast } from "@/hooks/use-toast";

import { useContent } from "@/context/ContentContext";

const Contact = () => {
  const { settings } = useContent();
  const { toast } = useToast();
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [formData, setFormData] = useState({
    name: "",
    email: "",
    subject: "",
    message: "",
  });

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsSubmitting(true);
    
    try {
      const fd = new FormData();
      fd.append("name", formData.name);
      fd.append("email", formData.email);
      fd.append("subject", formData.subject || "Website Inquiry");
      fd.append("message", formData.message);
      fd.append("form_type", "contact");

      const res = await fetch("/api/?action=submit_contact", {
        method: "POST",
        body: fd
      });

      const json = await res.json().catch(() => ({}));
      if (!res.ok) {
        throw new Error(json.error || "Failed to submit message");
      }

      toast({
        title: "Message Sent!",
        description: json.message || "Thank you for reaching out. We'll get back to you soon.",
      });
      setFormData({ name: "", email: "", subject: "", message: "" });
    } catch (err: unknown) {
      const errorMessage = err instanceof Error ? err.message : "Could not send message. Please try again or email us directly.";
      toast({
        title: "Submission Error",
        description: errorMessage,
        variant: "destructive"
      });
    } finally {
      setIsSubmitting(false);
    }
  };

  const handleChange = (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement>) => {
    setFormData({ ...formData, [e.target.name]: e.target.value });
  };

  const c = settings?.contact_details;

  const contactInfo = [
    {
      icon: MapPin,
      title: "Visit Us",
      content: c?.address || "123 Independence Ave,\nColombo 07, Sri Lanka",
      href: c?.map_url || "https://maps.google.com",
    },
    {
      icon: Phone,
      title: "Call Us",
      content: c?.phone || "+94 11 234 5678",
      href: `tel:${(c?.phone || "+94112345678").replace(/\s+/g, '')}`,
    },
    {
      icon: Mail,
      title: "Email Us",
      content: c?.email || "hello@akneeshwaram.org",
      href: `mailto:${c?.email || "hello@akneeshwaram.org"}`,
    },
    {
      icon: Clock,
      title: "Office Hours",
      content: c?.office_hours || "Mon - Fri: 9AM - 5PM",
      href: null,
    },
  ];

  return (
    <main className="min-h-screen pb-16 lg:pb-0">
      <SEOHead
        title="Contact Us | Akneeswaram Foundation Official Office & Inquiries"
        description="Get in touch with Akneeswaram Foundation for educational partnerships, volunteer opportunities, donations, and community initiatives in Sri Lanka."
        keywords="contact Akneeswaram Foundation, NGO Sri Lanka contact, donate Akneeswaram, volunteer Sri Lanka education"
        canonicalUrl="/contact"
        schema={{
          "@context": "https://schema.org",
          "@type": "ContactPage",
          "name": "Contact Akneeswaram Foundation",
          "url": "https://akneeswaram.org/contact",
          "description": "Contact details, address, and inquiry channels for Akneeswaram Foundation in Sri Lanka.",
          "mainEntity": {
            "@type": "NGO",
            "name": "Akneeswaram Foundation",
            "url": "https://akneeswaram.org",
            "email": c?.email || "hello@akneeshwaram.org",
            "telephone": c?.phone || "+94 11 234 5678",
            "address": {
              "@type": "PostalAddress",
              "streetAddress": c?.address || "123 Independence Ave, Colombo 07",
              "addressCountry": "LK"
            },
            "contactPoint": {
              "@type": "ContactPoint",
              "telephone": c?.phone || "+94 11 234 5678",
              "contactType": "general inquiries",
              "availableLanguage": ["Tamil", "English", "Sinhala"]
            }
          }
        }}
      />
      <Header />

      <PageHeader
        title="Contact Us"
        subtitle="We'd love to hear from you"
        backgroundImage="/hero_bg_2.jpg"
      />

      {/* Contact Section - Mobile optimized */}
      <section className="py-10 sm:py-14 lg:py-20">
        <div className="container mx-auto px-5 sm:px-6">
          <div className="grid lg:grid-cols-2 gap-8 sm:gap-10 lg:gap-12">
            {/* Contact Info */}
            <motion.div
              initial={{ opacity: 0, x: -30 }}
              whileInView={{ opacity: 1, x: 0 }}
              viewport={{ once: true }}
            >
              <span className="inline-block px-3 py-1 sm:px-4 sm:py-1.5 rounded-full bg-accent/20 text-accent-foreground text-[10px] sm:text-xs lg:text-sm font-semibold uppercase tracking-wider mb-3">
                Get in Touch
              </span>
              <h2 className="text-xl sm:text-2xl lg:text-4xl font-bold text-foreground mb-3 sm:mb-4 font-display">
                We'd Love to Hear From You
              </h2>
              <p className="text-muted-foreground text-sm sm:text-base lg:text-lg leading-relaxed mb-5 sm:mb-6 lg:mb-8">
                Whether you want to volunteer, donate, or simply learn more about our work, we're here to help.
              </p>

              {/* Contact Cards - 2x2 grid on mobile */}
              <div className="grid grid-cols-2 gap-3 sm:gap-4">
                {contactInfo.map((item, index) => {
                  const Icon = item.icon;
                  const Wrapper = item.href ? motion.a : motion.div;
                  return (
                    <Wrapper
                      key={item.title}
                      href={item.href || undefined}
                      target={item.href?.startsWith("http") ? "_blank" : undefined}
                      className="bg-card rounded-xl sm:rounded-2xl p-3 sm:p-4 lg:p-5 shadow-soft border border-border/50 hover:shadow-elevated transition-all"
                      initial={{ opacity: 0, y: 20 }}
                      whileInView={{ opacity: 1, y: 0 }}
                      viewport={{ once: true }}
                      transition={{ delay: index * 0.1 }}
                      whileHover={{ y: -4 }}
                      whileTap={{ scale: 0.98 }}
                    >
                      <div className="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 rounded-lg sm:rounded-xl bg-primary/10 flex items-center justify-center mb-2 sm:mb-3">
                        <Icon className="w-4 h-4 sm:w-5 sm:h-5 lg:w-6 lg:h-6 text-primary" />
                      </div>
                      <h3 className="font-semibold text-card-foreground text-xs sm:text-sm lg:text-base mb-0.5 sm:mb-1">
                        {item.title}
                      </h3>
                      <p className="text-muted-foreground text-[10px] sm:text-xs lg:text-sm whitespace-pre-line leading-relaxed">
                        {item.content}
                      </p>
                    </Wrapper>
                  );
                })}
              </div>
            </motion.div>

            {/* Contact Form - Mobile optimized */}
            <motion.div
              initial={{ opacity: 0, x: 30 }}
              whileInView={{ opacity: 1, x: 0 }}
              viewport={{ once: true }}
              transition={{ delay: 0.2 }}
            >
              <form 
                onSubmit={handleSubmit} 
                className="bg-card rounded-xl sm:rounded-2xl lg:rounded-3xl p-4 sm:p-5 lg:p-8 shadow-soft border border-border/50"
              >
                <h3 className="text-lg sm:text-xl lg:text-2xl font-bold text-card-foreground font-display mb-4 sm:mb-5 lg:mb-6">
                  Send a Message
                </h3>

                <div className="space-y-3 sm:space-y-4">
                  <div>
                    <label htmlFor="name" className="block text-xs sm:text-sm font-medium text-card-foreground mb-1.5 sm:mb-2">
                      Your Name
                    </label>
                    <input
                      type="text"
                      id="name"
                      name="name"
                      value={formData.name}
                      onChange={handleChange}
                      required
                      className="w-full px-3 sm:px-4 py-2.5 sm:py-3 lg:py-3.5 rounded-lg sm:rounded-xl border border-border bg-muted/50 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all text-sm sm:text-base"
                      placeholder="Enter your name"
                    />
                  </div>

                  <div>
                    <label htmlFor="email" className="block text-xs sm:text-sm font-medium text-card-foreground mb-1.5 sm:mb-2">
                      Email Address
                    </label>
                    <input
                      type="email"
                      id="email"
                      name="email"
                      value={formData.email}
                      onChange={handleChange}
                      required
                      className="w-full px-3 sm:px-4 py-2.5 sm:py-3 lg:py-3.5 rounded-lg sm:rounded-xl border border-border bg-muted/50 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all text-sm sm:text-base"
                      placeholder="Enter your email"
                    />
                  </div>

                  <div>
                    <label htmlFor="subject" className="block text-xs sm:text-sm font-medium text-card-foreground mb-1.5 sm:mb-2">
                      Subject
                    </label>
                    <input
                      type="text"
                      id="subject"
                      name="subject"
                      value={formData.subject}
                      onChange={handleChange}
                      required
                      className="w-full px-3 sm:px-4 py-2.5 sm:py-3 lg:py-3.5 rounded-lg sm:rounded-xl border border-border bg-muted/50 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all text-sm sm:text-base"
                      placeholder="What is this about?"
                    />
                  </div>

                  <div>
                    <label htmlFor="message" className="block text-xs sm:text-sm font-medium text-card-foreground mb-1.5 sm:mb-2">
                      Message
                    </label>
                    <textarea
                      id="message"
                      name="message"
                      value={formData.message}
                      onChange={handleChange}
                      required
                      rows={4}
                      className="w-full px-3 sm:px-4 py-2.5 sm:py-3 lg:py-3.5 rounded-lg sm:rounded-xl border border-border bg-muted/50 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all resize-none text-sm sm:text-base"
                      placeholder="Your message..."
                    />
                  </div>

                  <motion.button 
                    type="submit" 
                    className="btn-primary w-full text-sm sm:text-base py-3 sm:py-3.5 lg:py-4 flex items-center justify-center gap-2 disabled:opacity-70"
                    disabled={isSubmitting}
                    whileTap={{ scale: 0.98 }}
                  >
                    {isSubmitting ? (
                      <>
                        <div className="w-4 h-4 sm:w-5 sm:h-5 border-2 border-white/30 border-t-white rounded-full animate-spin" />
                        Sending...
                      </>
                    ) : (
                      <>
                        <Send className="w-4 h-4 sm:w-5 sm:h-5" />
                        Send Message
                      </>
                    )}
                  </motion.button>
                </div>
              </form>
            </motion.div>
          </div>
        </div>
      </section>

      <Footer />
    </main>
  );
};

export default Contact;
