# Theme Update Analysis - Client Requirements
**Date:** 2025-11-08
**Checkpoint Tag:** v1.0-pre-client-changes

---

## Executive Summary

This document outlines all required changes to comply with client's legal and accuracy requirements for their pet care business operating in Maryland. The changes address four main areas:

1. **Remove Before/After Images** - False advertisement concerns
2. **Update Service Area** - Accurate geographic coverage
3. **Correct Mobile Van Claims** - No van, only equipped caretakers
4. **Limit Veterinary Claims** - Legal compliance for healthcare scope

---

## 1. BEFORE/AFTER IMAGES REMOVAL

### Issue
Client states: *"I think I would like to remove any before and after images. It seems like false advertisement which is illegal in the US"*

### Affected Files & Changes Required

#### A. Template Files

##### **File:** [front-page.php](front-page.php)

**Section 1: Masonry Gallery (Lines 229-400)**
- **Current:** Section titled "Real Results. Happy Pets." with subtitle "See the transformations our care delivers."
- **Action:**
  - Change title to "Service Showcase" or "Our Happy Clients"
  - Remove subtitle about "transformations"
  - Replace gallery images with service photos (grooming in action, pet sitting, training sessions)
  - Remove `gallery-item--before-after` CSS classes (Lines 277, 317, 367)

**Section 2: Service Carousel (Lines 414-571)**
- **Current:** Multiple cards with `data-label="Before"` and `data-label="After"` attributes
- **Action:**
  - Remove all `data-label` attributes
  - Replace before/after image pairs with single service showcase images
  - Update carousel card structure to show services, not transformations

**Files needing image replacement:**
```
Lines 414-421: Pet Care card - remove before/after labels
Lines 447-454: Exotic Animal Care - remove before/after labels
Lines 479-486: Private Dog Training - remove before/after labels
Lines 512-519: OTSD Support - remove before/after labels
Lines 544-551: Livestock Care - remove before/after labels
```

##### **File:** [page-our-services.php](page-our-services.php)

**Section: Before/After Gallery (Lines 509-571)**
- **Current:** Entire section with title "See the Difference Our Training Makes"
- **Action:**
  - **REPLACE ENTIRE SECTION** with "Service Showcase" section
  - Remove all before/after image pairs:
    - Lines 519-536: "Reactivity to Calm Focus"
    - Lines 539-556: "Anxious to Confident"
  - Create new content showing:
    - Service delivery photos
    - Caretaker working with pets
    - Happy pet photos (without comparison context)
    - Equipment/facility photos

**Images to replace:**
```
/assets/services/service-training-before.png
/assets/services/service-training-after.png
/assets/services/service-sitting-before.png
/assets/services/service-sitting-after.png
/assets/services/service-exotic-before.jpg
/assets/services/service-exotic-after.jpg
/assets/services/service-otsd-before.jpg
/assets/services/service-otsd-after.jpg
```

##### **File:** [page-trainers.php](page-trainers.php)

**Section: Success Stories (Lines 328-524)**
- **Current:** Four detailed success stories with before/after transformations
- **Action:**
  - **KEEP** the section but **REMOVE transformation language**
  - Change structure from before→after to "Client Success Stories"
  - Remove transformation boxes (`.transformation-box--before` / `--after`)
  - Remove before/after photo pairs (Lines 368-373)
  - Rewrite each story to focus on:
    - Client testimonial format
    - What services were provided
    - General positive outcomes (no specific before/after claims)

**Stories to rewrite:**
```
Lines 328-345: Rachael & Name (German Shepherd)
Lines 389-405: Max (Rescue Mix)
Lines 449-465: Bella (Labrador Puppy)
Lines 509-524: Rocky (Pit Bull Mix)
```

##### **File:** [page-gallery.php](page-gallery.php)

**Line 13: Page Subtitle**
- **Current:** "Real results, real transformations, real happy pets"
- **Change to:** "Professional pet care services in action"

---

#### B. SCSS Files (Styling)

##### **File:** [assets/scss/pages/_our-services.scss](assets/scss/pages/_our-services.scss)

**Lines 846-959: Before/After Gallery Styling**
- **Action:** REFACTOR into `.service-showcase` styling
- **Keep:** General card layout, hover effects, responsive grid
- **Remove:**
  - `.before-after-item__images` two-column grid (Line 898)
  - `.before-after-item__label` with red/green color coding (Lines 921-942)
  - Before/After specific color gradients
- **Replace with:** Single image showcase cards with service category labels

**Lines 1399-1412: Responsive Before/After**
- **Action:** Update to match new `.service-showcase` class names

##### **File:** [assets/scss/pages/_trainers-page.scss](assets/scss/pages/_trainers-page.scss)

**Lines 804-1087: Success Stories Section**
- **Action:** REFACTOR transformation styling
- **Keep:** Card layout, hover effects, testimonial structure
- **Remove:**
  - Lines 859-963: Before/After photo split grid
  - Lines 895-963: Photo side labels ("BEFORE"/"AFTER" pseudo-elements)
  - Lines 999-1156: Transformation boxes with red/green styling
  - Lines 1156-1170: Transformation arrow animation
- **Replace with:** Simple testimonial card with single client photo

##### **File:** [assets/scss/sections/_masonry-gallery.scss](assets/scss/sections/_masonry-gallery.scss)

**Line 323: Before/After Gallery Item**
- **Current:** `.gallery-item--before-after { --accent-color: var(--primary); }`
- **Action:** Remove this variant or repurpose for general service showcase items

---

#### C. Design Preservation Strategy

**What to Keep:**
- Card-based layouts with hover effects
- Responsive grid systems
- Color scheme (primary green/gold)
- Border radius and shadows
- Typography hierarchy
- Spacing and padding systems

**What to Change:**
- Remove all red (before) vs. green (after) color coding
- Replace side-by-side image comparisons with single images
- Remove transformation language and arrows
- Change section titles from "results/transformations" to "services/showcase"

---

## 2. SERVICE AREA UPDATES

### Issue
Client states: *"I would say the service area includes northern Maryland, central maryland, and the DMV area."*

### Current vs. Desired State

**Current:** Maryland, Pennsylvania, Virginia, West Virginia
**New:** Northern Maryland, Central Maryland, and DMV area

### Affected Files & Changes Required

#### A. Primary Service Area Page

##### **File:** [page-service-area.php](page-service-area.php)

**Line 30: Subtitle**
- **Current:** "We proudly provide professional pet care, training, and exotic animal services across Maryland, Pennsylvania, Virginia, and West Virginia."
- **Change to:** "We proudly provide professional pet care, training, and exotic animal services across northern Maryland, central Maryland, and the DMV area."

**Lines 47-130: Service Area Cards Grid**
- **Current:** 4 cards (Maryland, Pennsylvania, Virginia, West Virginia)
- **Action:** REDUCE to 3 cards or redesign layout

**Recommended approach:**
1. **Keep Maryland card** (Lines 47-70) but update cities:
   - **Northern MD:** Frederick, Hagerstown, Westminster, Thurmond
   - **Central MD:** Rockville, Gaithersburg, Germantown, Ellicott City, Damascus

2. **Create "DMV Area" card** to replace PA/VA/WV:
   - Washington, DC
   - Northern Virginia (Arlington, Alexandria, Falls Church)
   - Montgomery County, MD
   - Prince George's County, MD

3. **Remove:** Pennsylvania and West Virginia cards entirely

**Updated City Lists:**

**Northern Maryland:**
- Frederick
- Hagerstown
- Westminster
- Mount Airy
- Middletown
- Boonsboro
- Thurmond
- Point of Rocks

**Central Maryland:**
- Rockville
- Gaithersburg
- Germantown
- Bethesda
- Silver Spring
- Ellicott City
- Damascus
- Urbana
- Clarksburg
- Sykesville

**DMV Area:**
- Washington, DC
- Arlington, VA
- Alexandria, VA
- Falls Church, VA
- Bethesda, MD
- Chevy Chase, MD

---

#### B. Homepage Updates

##### **File:** [front-page.php](front-page.php)

**Multiple locations need updates:**

**Line 669:**
- **Current:** "Professional care across Maryland"
- **Change to:** "Professional care across Northern & Central Maryland and the DMV"

**Line 700:**
- **Current:** "Service Area: Rockville & Beyond"
- **Keep or change to:** "Service Area: Northern MD, Central MD & DMV"

**Line ~655-670 area:**
- **Current:** "We serve all of Maryland including Baltimore, Annapolis, Frederick, and surrounding"
- **Change to:** "We serve Northern Maryland, Central Maryland, and the DMV area including Frederick, Rockville, Gaithersburg, and Washington DC"

**Line ~1000+:**
- **Current:** "Trusted by Pet Parents Across Maryland"
- **Change to:** "Trusted by Pet Parents in Northern MD, Central MD & the DMV"

---

#### C. Footer Updates

##### **File:** [footer.php](footer.php)

**Line 31:**
- **Current:** "Certified Pet Care, DC Metro"
- **Change to:** "Certified Pet Care, DMV & Maryland"

**Line 128:**
- **Current:** "DC Metro Area"
- **Keep or update to:** "Northern MD, Central MD & DMV"

**Line 211:**
- **Current:** "Join hundreds of happy pet families in the DC Metro"
- **Change to:** "Join hundreds of happy pet families in Northern Maryland, Central Maryland, and the DMV"

**Line 233:**
- **Current:** "Made with ❤️ for pets in DC Metro"
- **Change to:** "Made with ❤️ for pets in Northern MD, Central MD & DMV"

---

#### D. Contact Page

##### **File:** [page-contact.php](page-contact.php)

**Lines 174-176:**
- **Current:**
  ```html
  <h3>Service Area</h3>
  <p>Washington DC Metro</p>
  <p>DC, MD, Northern VA</p>
  ```
- **Change to:**
  ```html
  <h3>Service Area</h3>
  <p>Northern MD, Central MD & DMV</p>
  <p>Maryland & Washington DC Region</p>
  ```

**Lines 245-246: FAQ Answer**
- **Current:** "We serve the entire DC Metro area including Washington DC, Maryland, and Northern Virginia."
- **Change to:** "We serve Northern Maryland, Central Maryland, and the DMV area including Frederick, Rockville, Gaithersburg, and Washington DC."

---

#### E. Services Page

##### **File:** [page-our-services.php](page-our-services.php)

**Line ~250+:**
- **Current:** "We serve all of Maryland including Rockville, Bethesda, Silver Spring, Frederick, Annapolis, Baltimore, and surrounding counties."
- **Change to:** "We serve Northern Maryland and Central Maryland including Frederick, Rockville, Bethesda, Gaithersburg, Silver Spring, and the DMV area."

---

#### F. Careers Page

##### **File:** [page-careers.php](page-careers.php)

**Line 62:**
- **Current:** "We accept applicants from DMV, West Virginia, and southern Pennsylvania"
- **Change to:** "We accept applicants from Northern Maryland, Central Maryland, and the DMV area"

---

#### G. Blog Pages

**Files:** All blog template files
- page-blog-service-dog-benefits.php
- page-blog-exotic-pet-care-guide.php
- page-blog-dog-training-signs.php

**Footer text (appears in all):**
- **Current:** "The Sharp K9 provides professional pet care, dog training, and service dog support in the DC Metro area."
- **Change to:** "The Sharp K9 provides professional pet care, dog training, and service dog support in Northern Maryland, Central Maryland, and the DMV area."

---

#### H. React Coverage Map Component

##### **File:** [react-islands/src/islands/CoverageMap.jsx](react-islands/src/islands/CoverageMap.jsx)

**Lines 18-26: Location Data**
- **Current:** 7 locations including PA, VA, WV locations
- **Action:** REMOVE Pennsylvania and West Virginia locations

**Keep only Maryland & DMV locations:**
```jsx
const LOCATIONS = [
  { name: "Frederick, MD", position: [39.4143, -77.4105] },
  { name: "Hagerstown, MD", position: [39.6418, -77.7199] },
  { name: "Germantown, MD", position: [39.1732, -77.2716] },
  { name: "Rockville, MD", position: [39.0837, -77.1487] },
  { name: "Gaithersburg, MD", position: [39.1559, -77.2011] },
  { name: "Washington, DC", position: [38.9072, -77.0369] },
];
```

**Lines 47, 61: Map Center**
- **Keep centered on:** Frederick, MD `[39.4143, -77.4105]`
- **Adjust radius if needed** to cover Northern/Central MD + DMV appropriately

---

## 3. MOBILE VAN CORRECTIONS

### Issue
Client states: *"We do not have a fully-equipped mobile care van. We have fully equipped pet caretakers who can provide bathing, nail trims, pet sitting, and medication administration."*

### Critical False Claims

**Most Problematic:**
1. Text claiming "Fully-equipped mobile care unit"
2. Image showing actual service van (`mobile_pet_care.png`)

### Affected Files & Changes Required

#### A. Homepage - Mobile Care Section

##### **File:** [front-page.php](front-page.php)

**Lines 626-706: Entire Mobile Pet Care Section**

**Line 632: Badge Text**
- **Current:** "On-The-Go Care"
- **Change to:** "In-Home Care" or "Professional Care"

**Line 633: Section Title**
- **Current:** "Mobile Pet Care That Comes to You"
- **Change to:** "Professional In-Home Pet Care"

**Lines 635-640: Description Paragraph**
- **Current:** References to "mobile pet care service"
- **Rewrite to:** Focus on caretakers coming to your home with professional equipment

**Line 648: CRITICAL - Feature Bullet**
- **Current:** "Fully-equipped mobile care unit"
- **Change to:** "Fully equipped pet caretakers"

**Line 690: Image & Alt Text**
- **Current:** `<img src="/assets/images/mobile_pet_care.png" alt="Mobile Pet Care Van">`
- **Action:**
  - **REPLACE IMAGE** with photo of actual caretaker with pet care equipment
  - **Change alt text to:** "Professional Pet Caretaker"

**Line 1466: Hiring Section**
- **Current:** "Join our mobile care team"
- **Change to:** "Join our in-home care team"

---

**Line 1006: FAQ Answer**
- **Current:** "Our mobile pet care brings professional service directly to your"
- **Change to:** "Our in-home pet care brings professional service directly to your"

**Line 1103: Testimonial**
- **Current:** "Mobile care made training stress-free"
- **Change to:** "In-home care made training stress-free"

---

#### B. Image Asset Replacement

##### **File:** [assets/images/mobile_pet_care.png](assets/images/mobile_pet_care.png)

**Current:** Image of branded green/gold service van
**Action:** REPLACE with photo showing:
- Pet caretaker with grooming equipment
- Caretaker with pet care supplies bag/kit
- Professional caretaker interacting with pet in home setting

---

#### C. SCSS File (Optional)

##### **File:** [assets/scss/sections/_mobile-pet-care.scss](assets/scss/sections/_mobile-pet-care.scss)

**Action:** Consider renaming file and classes for consistency:
- Rename file to `_in-home-care.scss`
- Update class names from `.mobile-pet-care` to `.in-home-care`
- **NOTE:** This is optional - CSS class names don't make false claims to customers

---

#### D. Services Mentioned

**Ensure all mentions of mobile/in-home care specify:**
- Bathing
- Nail trims
- Pet sitting
- Medication administration

**Remove any implications of:**
- Specialized veterinary equipment
- Mobile surgical units
- Advanced medical facilities

---

## 4. VETERINARY SCOPE LIMITATIONS

### Issue
Client states: *"The veterinary side only includes medication administration and first aid. It goes no further other than watching for signs of illness. It is illegal to insinuate I can provide anything beyond those terms as that would be misrepresentation of a health care provider"*

### Legal Scope Allowed:
1. Medication administration (owner-prescribed only)
2. First aid
3. Watching for signs of illness

### NOT Allowed:
- Diagnosis
- Prescribing medications
- Medical treatment beyond first aid
- Veterinary procedures
- Health assessments/evaluations

### Affected Files & Changes Required

#### A. Homepage

##### **File:** [front-page.php](front-page.php)

**Line 184:**
- **Current:** "Medication, diet logs, and walk reports—tracked and shared."
- **Assessment:** ACCEPTABLE - just tracking/logging
- **Action:** Add clarification: "Owner-prescribed medication administration"

**Lines 987-988: FAQ - Special Needs Care**
- **Current:** "We specialize in special-needs care! Our team has experience with mobility challenges, medication administration, senior pets, anxiety, and chronic conditions."
- **Issue:** "Chronic conditions" and "anxiety" could imply medical treatment
- **Change to:** "We specialize in special-needs care! Our team has experience with mobility assistance, owner-prescribed medication administration, senior pet care routines, and following veterinarian-prescribed care plans."

---

#### B. Services Page

##### **File:** [page-our-services.php](page-our-services.php)

**Line 474: Luxury Pet Sitting Benefits**
- **Current:** "Medication administration"
- **Change to:** "Owner-prescribed medication administration"

**Line 560: Livestock Care**
- **Current:** "Professional care for barn animals including horses, goats, chickens, and farm livestock with complex feeding schedules and medication needs."
- **Issue:** "Medication needs" implies assessment/management
- **Change to:** "Professional care for barn animals including horses, goats, chickens, and farm livestock with feeding schedules and owner-prescribed medication administration."

---

#### C. Caretakers Page

##### **File:** [page-caretakers.php](page-caretakers.php)

**Line 69: Caretaker Specialty**
- **Current:** "High-maintenance pet specialist. Expert in complex routines and medication administration."
- **Change to:** "High-maintenance pet specialist. Expert in complex routines and owner-prescribed medication administration."

**Line 341: Day-in-Life Timeline**
- **Current:** "Breakfast & Medication"
- **Change to:** "Breakfast & Prescribed Medication"

---

#### D. Service Carousel

##### **File:** [front-page.php](front-page.php) - Line 560

**Livestock Care Service Card:**
- **Current:** Same as page-our-services.php line 560
- **Apply same change:** "owner-prescribed medication administration"

---

#### E. Blog Content & Educational Materials

**Files:**
- BLOG-POSTS-TO-CREATE.md
- exotic-post-content.html
- create-exotic-post.php

**Action Required:**
1. Review all health-related content
2. Add disclaimers: "Consult a licensed veterinarian for health concerns"
3. Change language from:
   - "We provide..." → "We can help administer veterinarian-prescribed..."
   - "Health check-ups" → "Monitoring and reporting health observations"
   - "Treating conditions" → "Following veterinarian care plans"

**Specific Changes:**

**References to "veterinary care":**
- **Change to:** "We work with your veterinarian to follow prescribed care plans"

**"Wellness exams" or "health assessments":**
- **Remove or change to:** "We watch for signs of illness and report to your veterinarian"

**"Early detection of health issues":**
- **Change to:** "We monitor pets and alert owners to concerning signs for veterinary evaluation"

---

#### F. Add Disclaimer (Recommended)

**Location:** Footer or About page

**Suggested text:**
> "The Sharp K9 is not a veterinary care provider. We provide pet care services including owner-prescribed medication administration, basic first aid, and monitoring for signs of illness. All medical concerns should be directed to a licensed veterinarian. We work closely with your veterinarian to ensure your pet's health and safety."

---

## 5. IMPLEMENTATION PRIORITY

### Phase 1: Critical Legal Compliance (Highest Priority)
1. Remove/replace mobile van image and claims
2. Update veterinary scope language across all files
3. Remove before/after transformation claims

### Phase 2: Geographic Accuracy
1. Update service area descriptions
2. Modify CoverageMap.jsx locations
3. Update all footers and contact info

### Phase 3: Design Refactoring
1. Rebuild "Service Showcase" section to replace before/after
2. Update SCSS files for new styling
3. Source new images for showcases

---

## 6. FILES SUMMARY

### Total Files Requiring Changes: **15+ template files**

**High Priority (Legal/Accuracy):**
- front-page.php (multiple sections)
- page-our-services.php
- page-caretakers.php
- assets/images/mobile_pet_care.png (IMAGE REPLACEMENT)

**Medium Priority (Geographic):**
- page-service-area.php
- footer.php
- page-contact.php
- page-careers.php
- CoverageMap.jsx

**Lower Priority (Design/Styling):**
- page-trainers.php (success stories rewrite)
- page-gallery.php (subtitle)
- assets/scss/pages/_our-services.scss
- assets/scss/pages/_trainers-page.scss
- assets/scss/sections/_masonry-gallery.scss
- assets/scss/sections/_mobile-pet-care.scss

**Content Review:**
- All blog template files (3+)
- Blog content files (BLOG-POSTS-TO-CREATE.md, etc.)

---

## 7. DESIGN PRESERVATION NOTES

**Visual Identity to Maintain:**
- Primary green (#something) and gold accent colors
- Card-based layouts with hover effects
- Responsive grid systems
- Typography hierarchy (headings, body text)
- Border radius and shadow styling
- Spacing/padding consistency

**What Changes Visually:**
- No more red (before) vs. green (after) color coding
- Single images instead of side-by-side comparisons
- Remove transformation arrows and progress indicators
- Section titles change focus from "results" to "services"

**New Content Needed:**
- 8-12 new "service showcase" images
- 1 image of caretaker with equipment (to replace van)
- Optional: testimonial photos (non-transformation context)

---

## 8. NEXT STEPS

After approval of this analysis:

1. **Create backup branch** (already done with tag `v1.0-pre-client-changes`)
2. **Begin Phase 1 changes** (legal compliance)
3. **Test each section** after changes
4. **Source new images** as needed
5. **Review with client** before final deployment

---

## Notes

- All line numbers are approximate and based on current file state
- Some files may have been modified since analysis
- Always verify line numbers before editing
- Keep git commits small and focused on specific changes
- Test responsive design after SCSS changes

---

**Analysis Complete**
Ready for implementation upon client approval.
