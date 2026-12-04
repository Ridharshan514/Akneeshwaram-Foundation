import { motion } from "framer-motion";

const tickerItems = [
  "🎭 போதைப்பொருள் ஒழிப்பு விழிப்புணர்வு வீதி நாடகங்கள் நாடளாவிய ரீதியில் முன்னெடுப்பு",
  "📚 க.பொ.த சாதாரண தர & உயர் தர மாணவர்களுக்கான இலவச கணித & Physics கருத்தரங்குகள்",
  "🎒 கிராமிய மாணவர்களுக்கான இலவசக் கல்வி உபகரணங்கள் & புத்தகங்கள் வழங்கல்",
  "✨ சுகமே சூழ்க அகிலம் ஆளும் அக்னீஸ்வரம் — ஆன்மீக அறப்பணிகள் & நல்வழி வழிகாட்டல்",
  "🤝 போதைப்பொருளற்ற சமூகத்தை உருவாக்குவோம் — இளைய தலைமுறையினரை வலுப்படுத்துவோம்",
  "🌟 Free Educational Seminars & School Supplies Support for Rural Students",
];

const Ticker = () => {
  return (
    <div className="relative bg-secondary text-white py-3 sm:py-3.5 overflow-hidden">
      {/* Animated gradient overlay */}
      <motion.div 
        className="absolute inset-0"
        style={{
          background: "linear-gradient(90deg, hsla(349, 85%, 44%, 0.1), transparent 30%, transparent 70%, hsla(349, 85%, 44%, 0.1))",
        }}
        animate={{
          backgroundPosition: ["0% 0%", "100% 0%"],
        }}
        transition={{
          duration: 10,
          repeat: Infinity,
          repeatType: "mirror",
        }}
      />
      
      {/* Gold accent line at top with shimmer */}
      <div className="absolute top-0 left-0 right-0 h-[2px] overflow-hidden">
        <div className="absolute inset-0 bg-gradient-to-r from-transparent via-accent to-transparent opacity-60" />
        <motion.div
          className="absolute inset-0 w-1/3"
          style={{
            background: "linear-gradient(90deg, transparent, rgba(241, 196, 15, 0.8), transparent)",
          }}
          animate={{ x: ["-100%", "400%"] }}
          transition={{ duration: 3, repeat: Infinity, ease: "linear" }}
        />
      </div>
      
      <motion.div 
        className="relative flex whitespace-nowrap"
        animate={{ x: ["0%", "-33.333%"] }}
        transition={{ 
          x: {
            repeat: Infinity,
            repeatType: "loop",
            duration: 35,
            ease: "linear",
          },
        }}
      >
        {[...tickerItems, ...tickerItems, ...tickerItems].map((item, index) => (
          <div key={index} className="flex items-center px-6 sm:px-10">
            <span className="text-xs sm:text-sm font-medium tracking-wide">{item}</span>
            <motion.span 
              className="mx-6 sm:mx-10 text-accent text-lg"
              animate={{ 
                rotate: [0, 180, 360],
                scale: [1, 1.2, 1],
              }}
              transition={{ 
                duration: 4, 
                repeat: Infinity,
                delay: index * 0.5,
              }}
            >
              ✦
            </motion.span>
          </div>
        ))}
      </motion.div>
      
      {/* Bottom accent line */}
      <div className="absolute bottom-0 left-0 right-0 h-[1px] bg-gradient-to-r from-transparent via-white/10 to-transparent" />
    </div>
  );
};

export default Ticker;
