import { useState } from "react";
import { motion } from "framer-motion";
import { Mail, ArrowRight, CheckCircle, Loader2 } from "lucide-react";
import { useToast } from "@/hooks/use-toast";

interface NewsletterSignupProps {
  variant?: "footer" | "inline";
}

const NewsletterSignup = ({ variant = "footer" }: NewsletterSignupProps) => {
  const { toast } = useToast();
  const [email, setEmail] = useState("");
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [isSubscribed, setIsSubscribed] = useState(false);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!email) return;

    setIsSubmitting(true);
    
    try {
      const fd = new FormData();
      fd.append("email", email);
      const res = await fetch("/api/?action=subscribe_newsletter", {
        method: "POST",
        body: fd
      });
      const json = await res.json().catch(() => ({}));
      if (!res.ok) {
        throw new Error(json.error || "Subscription failed");
      }
      setIsSubscribed(true);
      toast({
        title: "Successfully Subscribed!",
        description: json.message || "Thank you for joining our newsletter.",
      });
      setEmail("");
    } catch (err: unknown) {
      const errorMessage = err instanceof Error ? err.message : "Could not complete subscription. Please try again.";
      toast({
        title: "Subscription Error",
        description: errorMessage,
        variant: "destructive"
      });
    } finally {
      setIsSubmitting(false);
    }
    
    // Reset after 3 seconds
    setTimeout(() => setIsSubscribed(false), 3000);
  };

  if (variant === "footer") {
    return (
      <div className="w-full">
        <h4 className="text-sm sm:text-base font-bold text-accent mb-3">
          Stay Updated
        </h4>
        <p className="text-primary-foreground/60 text-xs sm:text-sm mb-4 leading-relaxed">
          Get the latest news and updates from our foundation.
        </p>
        
        {isSubscribed ? (
          <motion.div
            initial={{ opacity: 0, scale: 0.9 }}
            animate={{ opacity: 1, scale: 1 }}
            className="flex items-center gap-2 text-accent text-sm"
          >
            <CheckCircle className="w-5 h-5" />
            <span>Thank you for subscribing!</span>
          </motion.div>
        ) : (
          <form onSubmit={handleSubmit} className="flex gap-2">
            <div className="relative flex-1">
              <Mail className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-primary-foreground/40" />
              <input
                type="email"
                value={email}
                onChange={(e) => setEmail(e.target.value)}
                placeholder="Your email"
                required
                className="w-full pl-10 pr-4 py-2.5 rounded-lg bg-primary-foreground/5 border border-primary-foreground/10 text-white placeholder:text-primary-foreground/40 text-sm focus:outline-none focus:border-accent transition-colors"
              />
            </div>
            <motion.button
              type="submit"
              disabled={isSubmitting}
              className="px-4 py-2.5 rounded-lg bg-accent text-secondary font-semibold text-sm hover:bg-accent/90 transition-colors disabled:opacity-70 flex items-center gap-1"
              whileHover={{ scale: 1.02 }}
              whileTap={{ scale: 0.98 }}
            >
              {isSubmitting ? (
                <Loader2 className="w-4 h-4 animate-spin" />
              ) : (
                <>
                  Join
                  <ArrowRight className="w-3 h-3" />
                </>
              )}
            </motion.button>
          </form>
        )}
      </div>
    );
  }

  // Inline variant for CTA sections
  return (
    <motion.div
      className="w-full max-w-md mx-auto"
      initial={{ opacity: 0, y: 20 }}
      whileInView={{ opacity: 1, y: 0 }}
      viewport={{ once: true }}
    >
      {isSubscribed ? (
        <motion.div
          initial={{ opacity: 0, scale: 0.9 }}
          animate={{ opacity: 1, scale: 1 }}
          className="flex items-center justify-center gap-2 text-accent text-base py-4"
        >
          <CheckCircle className="w-6 h-6" />
          <span>Thank you for subscribing!</span>
        </motion.div>
      ) : (
        <form onSubmit={handleSubmit} className="flex flex-col sm:flex-row gap-3">
          <div className="relative flex-1">
            <Mail className="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-muted-foreground" />
            <input
              type="email"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              placeholder="Enter your email"
              required
              className="w-full pl-12 pr-4 py-3.5 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder:text-white/50 text-sm sm:text-base focus:outline-none focus:border-accent transition-colors"
            />
          </div>
          <motion.button
            type="submit"
            disabled={isSubmitting}
            className="px-8 py-3.5 rounded-full bg-accent text-secondary font-semibold text-sm sm:text-base hover:bg-accent/90 transition-colors disabled:opacity-70 flex items-center justify-center gap-2"
            whileHover={{ scale: 1.02 }}
            whileTap={{ scale: 0.98 }}
          >
            {isSubmitting ? (
              <Loader2 className="w-5 h-5 animate-spin" />
            ) : (
              <>
                Subscribe
                <ArrowRight className="w-4 h-4" />
              </>
            )}
          </motion.button>
        </form>
      )}
    </motion.div>
  );
};

export default NewsletterSignup;
