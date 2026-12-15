// @ts-nocheck
// Original approved page interactions, retained during Vue integration.
export function mountReference(rootElement: HTMLElement) {
    const realWindow = globalThis.window,
        realDocument = globalThis.document;
    const controller = new AbortController(),
        observers = [],
        frames = new Set(),
        timers = new Set();
    let alive = true;
    const addEventListener = (type, listener, options = {}) =>
        realWindow.addEventListener(type, listener, {
            ...(typeof options === 'boolean' ? { capture: options } : options),
            signal: controller.signal,
        });
    const requestAnimationFrame = (fn) => {
        const id = realWindow.requestAnimationFrame((time) => {
            frames.delete(id);
            if (alive) fn(time);
        });
        frames.add(id);
        return id;
    };
    const data = {
        'sl-gallery-data':
            '[{"id":1,"file":"/media/phase01w/school-life/01-choir-community.png","alt":"Shared spirit — Keystone British Schools photograph","caption":"Shared spirit","category":"Community","filter":"Together","width":452,"height":329,"story":"A group photo in coordinated outfits captures the energy of being part of a school community."},{"id":2,"file":"/media/phase01w/school-life/02-school-community.png","alt":"Our people — Keystone British Schools photograph","caption":"Our people","category":"Community","filter":"Together","width":452,"height":329,"story":"Students and staff stand together outdoors, making room for a shared memory."},{"id":3,"file":"/media/phase01w/school-life/03-friendship-portrait-full.webp","alt":"A picture of belonging — Keystone British Schools photograph","caption":"A picture of belonging","category":"Community","filter":"Together","width":2048,"height":1365,"story":"A portrait of students together: sometimes belonging is something you can see."},{"id":4,"file":"/media/phase01w/school-life/04-sporting-day.png","alt":"The joy of playing — Keystone British Schools photograph","caption":"The joy of playing","category":"Sports","filter":"Outside","width":452,"height":329,"story":"A team on the field reminds us that movement, friendship and participation all matter."},{"id":5,"file":"/media/phase01w/school-life/05-computer-workshop.png","alt":"Learning by doing — Keystone British Schools photograph","caption":"Learning by doing","category":"Learning","filter":"Learning","width":452,"height":329,"story":"Students work side by side on laptops, exploring what they can create and learn."},{"id":6,"file":"/media/phase01w/school-life/06-everyday-connections.png","alt":"Between the moments — Keystone British Schools photograph","caption":"Between the moments","category":"Community","filter":"Together","width":452,"height":329,"story":"A candid moment between students shows the quieter side of life beyond lessons."},{"id":7,"file":"/media/phase01w/school-life/07-discovery-at-work.png","alt":"An idea takes shape — Keystone British Schools photograph","caption":"An idea takes shape","category":"Learning","filter":"Learning","width":452,"height":329,"story":"At the microscope, learning becomes something students can observe for themselves."},{"id":8,"file":"/media/phase01w/school-life/08-outside-classroom.png","alt":"Moments beyond the classroom — Keystone British Schools photograph","caption":"Moments beyond the classroom","category":"Community","filter":"Outside","width":452,"height":329,"story":"A photograph away from the classroom, where friends make new memories."},{"id":9,"file":"/media/phase01w/school-life/09-school-friends.png","alt":"The friends we make — Keystone British Schools photograph","caption":"The friends we make","category":"Community","filter":"Together","width":452,"height":329,"story":"A group picture gives everyday friendships a moment to last."},{"id":10,"file":"/media/phase01w/school-life/10-special-occasion.png","alt":"A day to remember — Keystone British Schools photograph","caption":"A day to remember","category":"Celebrations","filter":"Events","width":452,"height":329,"story":"A colourful celebration, remembered through the people who shared it."},{"id":11,"file":"/media/phase01w/school-life/11-student-community.png","alt":"Better together — Keystone British Schools photograph","caption":"Better together","category":"Community","filter":"Together","width":452,"height":329,"story":"Students gather in matching school outfits for a moment of shared pride."},{"id":12,"file":"/media/phase01w/school-life/12-friends-on-the-move.png","alt":"Where memories begin — Keystone British Schools photograph","caption":"Where memories begin","category":"Community","filter":"Outside","width":452,"height":329,"story":"Time outside school buildings can create some of the most memorable moments."},{"id":13,"file":"/media/phase01w/school-life/13-special-gathering.png","alt":"Together for the moment — Keystone British Schools photograph","caption":"Together for the moment","category":"Celebrations","filter":"Events","width":452,"height":329,"story":"A group of students together on a special day, capturing a shared occasion."},{"id":14,"file":"/media/phase01w/school-life/14-festive-day.png","alt":"A season of joy — Keystone British Schools photograph","caption":"A season of joy","category":"Celebrations","filter":"Events","width":452,"height":329,"story":"Festive clothing and happy faces mark a moment of celebration."},{"id":15,"file":"/media/phase01w/school-life/15-achievement-day.png","alt":"A moment to celebrate — Keystone British Schools photograph","caption":"A moment to celebrate","category":"Celebrations","filter":"Events","width":452,"height":329,"story":"Students display certificates, preserving a moment of achievement."},{"id":16,"file":"/media/phase01w/school-life/16-our-school-community.png","alt":"Our shared story — Keystone British Schools photograph","caption":"Our shared story","category":"Community","filter":"Together","width":452,"height":329,"story":"A portrait of students and friends who were part of the same moment."},{"id":17,"file":"/media/phase01w/school-life/17-classmates-together.png","alt":"Every day, a new story — Keystone British Schools photograph","caption":"Every day, a new story","category":"Community","filter":"Together","width":452,"height":329,"story":"A familiar setting, familiar faces and another photograph to remember."},{"id":18,"file":"/media/phase01w/school-life/18-school-community-outdoors.png","alt":"Life in full colour — Keystone British Schools photograph","caption":"Life in full colour","category":"Community","filter":"Outside","width":452,"height":329,"story":"An outdoor group portrait records another chapter in the school community."},{"id":19,"file":"/media/phase01w/school-life/19-formal-school-occasion.png","alt":"Dressed for the moment — Keystone British Schools school-life photograph or school guide","caption":"Dressed for the moment","category":"Celebrations","filter":"Events","width":452,"height":329,"story":"Students stand together in formal outfits and bright sashes, preserving a special occasion.","source":"Rectangle 21.png"},{"id":20,"file":"/media/phase01w/school-life/20-community-portrait.png","alt":"Faces behind the moments — Keystone British Schools school-life photograph or school guide","caption":"Faces behind the moments","category":"Community","filter":"Together","width":339,"height":456,"story":"A warm portrait of two members of the wider community, photographed together outdoors.","source":"Rectangle 22.png"},{"id":21,"file":"/media/phase01w/school-life/21-collective-environmental-action.png","alt":"One community, one planet — Keystone British Schools school-life photograph or school guide","caption":"One community, one planet","category":"Community","filter":"Events","width":452,"height":329,"story":"A large school group comes together with environmental banners: a shared message, carried together.","source":"Rectangle 23.png"},{"id":22,"file":"/media/phase01w/school-life/22-environmental-goals-team.png","alt":"Learning to care for our world — Keystone British Schools school-life photograph or school guide","caption":"Learning to care for our world","category":"Learning","filter":"Learning","width":452,"height":329,"story":"A small group sits with a colourful sustainability display, bringing environmental ideas into conversation.","source":"Rectangle 24.png"},{"id":23,"file":"/media/phase01w/school-life/23-environmental-awareness.png","alt":"Small actions, shared purpose — Keystone British Schools school-life photograph or school guide","caption":"Small actions, shared purpose","category":"Community","filter":"Outside","width":452,"height":329,"story":"Handmade signs and a bright recycling bin show students presenting ideas for a cleaner environment.","source":"Rectangle 25.png"},{"id":24,"file":"/media/phase01w/school-life/24-learning-with-guidance.png","alt":"Guidance in action — Keystone British Schools school-life photograph or school guide","caption":"Guidance in action","category":"Learning","filter":"Learning","width":452,"height":329,"story":"A student and adult work beside computer equipment, capturing a moment of practical learning.","source":"Rectangle 26.png"},{"id":25,"file":"/media/phase01w/school-life/25-learning-together-indoors.png","alt":"Listening, learning, together — Keystone British Schools school-life photograph or school guide","caption":"Listening, learning, together","category":"Learning","filter":"Learning","width":452,"height":329,"story":"Students sit together in a busy indoor session, taking in the moment as a group.","source":"Rectangle 27(1).png"},{"id":26,"file":"/media/phase01w/school-life/26-school-and-community-gathering.png","alt":"A gathering to remember — Keystone British Schools school-life photograph or school guide","caption":"A gathering to remember","category":"Celebrations","filter":"Events","width":452,"height":329,"story":"Students, children and adults gather for a large group photograph at a shared celebration.","source":"Rectangle 28.png"},{"id":27,"file":"/media/phase01w/school-life/27-approved-hairstyles-guide.png","alt":"The details of school life — Keystone British Schools school-life photograph or school guide","caption":"The details of school life","category":"Community","filter":"Together","width":494,"height":329,"story":"A visual guide explains the school’s approved hairstyles and grooming expectations.","source":"Rectangle 29.png"},{"id":28,"file":"/media/phase01w/school-life/28-music-demonstration.png","alt":"The sound of discovery — Keystone British Schools school-life photograph or school guide","caption":"The sound of discovery","category":"Learning","filter":"Learning","width":452,"height":329,"story":"A violin demonstration catches students watching and listening closely.","source":"Rectangle 30.png"},{"id":29,"file":"/media/phase01w/school-life/29-team-spirit-track.png","alt":"Together on the field — Keystone British Schools school-life photograph or school guide","caption":"Together on the field","category":"Sports","filter":"Outside","width":452,"height":329,"story":"A sports group in green and yellow stands side by side after time on the field.","source":"Rectangle 31.png"},{"id":30,"file":"/media/phase01w/school-life/30-shared-school-portrait.png","alt":"People make the place — Keystone British Schools school-life photograph or school guide","caption":"People make the place","category":"Community","filter":"Together","width":452,"height":329,"story":"A seated group portrait reflects the connections formed within the school community.","source":"Rectangle 32.png"},{"id":31,"file":"/media/phase01w/school-life/31-coaches-and-team.png","alt":"The team around the game — Keystone British Schools school-life photograph or school guide","caption":"The team around the game","category":"Sports","filter":"Outside","width":452,"height":329,"story":"A sporting moment brings students and accompanying adults together on the pitch.","source":"Rectangle 33.png"},{"id":32,"file":"/media/phase01w/school-life/32-young-learners.png","alt":"Our younger faces — Keystone British Schools school-life photograph or school guide","caption":"Our younger faces","category":"Community","filter":"Together","width":452,"height":329,"story":"Younger students gather outside for a cheerful group photo in uniform.","source":"Rectangle 34.png"},{"id":33,"file":"/media/phase01w/school-life/33-ready-for-the-match.png","alt":"Ready, set, together — Keystone British Schools school-life photograph or school guide","caption":"Ready, set, together","category":"Sports","filter":"Outside","width":452,"height":329,"story":"A smaller group of players in matching green and yellow sportswear stands together on the field.","source":"Rectangle 36.png"},{"id":34,"file":"/media/phase01w/school-life/34-early-years-celebration.png","alt":"Joy in the early years — Keystone British Schools school-life photograph or school guide","caption":"Joy in the early years","category":"Community","filter":"Together","width":452,"height":329,"story":"Young children gather indoors, sharing an energetic moment with their classmates.","source":"Rectangle 37.png"},{"id":35,"file":"/media/phase01w/school-life/35-first-learning-milestones.png","alt":"Small hands, big beginnings — Keystone British Schools school-life photograph or school guide","caption":"Small hands, big beginnings","category":"Learning","filter":"Learning","width":452,"height":329,"story":"Young learners hold up their books for a group picture—a glimpse of early learning.","source":"Rectangle 40.png"},{"id":36,"file":"/media/phase01w/school-life/36-school-community-portrait.png","alt":"United in uniform — Keystone British Schools school-life photograph","caption":"United in uniform","category":"Community","filter":"Together","width":508,"height":329,"story":"Students in white uniforms gather with adults for a group portrait outside the school building.","source":"Rectangle 41.png"},{"id":37,"file":"/media/phase01w/school-life/37-digital-learning-together.png","alt":"Learning, side by side — Keystone British Schools school-life photograph","caption":"Learning, side by side","category":"Learning","filter":"Learning","width":452,"height":329,"story":"At long tables of laptops, students work together and build confidence through practice.","source":"Rectangle 42.png"},{"id":38,"file":"/media/phase01w/school-life/38-young-performers-lineup.png","alt":"Our youngest on the carpet — Keystone British Schools school-life photograph","caption":"Our youngest on the carpet","category":"Celebrations","filter":"Events","width":452,"height":329,"story":"Younger children line up on a red carpet in matching outfits, ready to share a moment together.","source":"Rectangle 43.png"},{"id":39,"file":"/media/phase01w/school-life/39-student-event-portrait.png","alt":"A moment in the spotlight — Keystone British Schools school-life photograph","caption":"A moment in the spotlight","category":"Celebrations","filter":"Events","width":452,"height":329,"story":"Students pose for a photograph against colourful event decorations in school attire.","source":"Rectangle 44.png"},{"id":40,"file":"/media/phase01w/school-life/40-stage-performance.png","alt":"The joy of performing — Keystone British Schools school-life photograph","caption":"The joy of performing","category":"Celebrations","filter":"Events","width":452,"height":329,"story":"Young performers raise their gloved hands together during a coordinated presentation on the red carpet.","source":"Rectangle 45.png"},{"id":41,"file":"/media/phase01w/school-life/41-between-school-moments.png","alt":"The moments in between — Keystone British Schools school-life photograph","caption":"The moments in between","category":"Community","filter":"Together","width":452,"height":329,"story":"Students sit side by side on the steps, reminding us that daily school life includes quiet moments too.","source":"Rectangle 46.png"},{"id":42,"file":"/media/phase01w/school-life/42-playground-adventure.png","alt":"Up, down, and full of joy — Keystone British Schools school-life photograph","caption":"Up, down, and full of joy","category":"Community","filter":"Outside","width":452,"height":329,"story":"Children make their way around a colourful inflatable play slide, finding excitement outside the classroom.","source":"Rectangle 47.png"},{"id":43,"file":"/media/phase01w/school-life/43-festive-group-portrait.png","alt":"Season of smiles — Keystone British Schools school-life photograph","caption":"Season of smiles","category":"Celebrations","filter":"Events","width":452,"height":329,"story":"Students in red and white festive outfits gather outdoors to capture the joy of the season.","source":"Rectangle 48.png"},{"id":44,"file":"/media/phase01w/school-life/44-friends-on-an-outing.png","alt":"Friends beyond the classroom — Keystone British Schools school-life photograph","caption":"Friends beyond the classroom","category":"Community","filter":"Outside","width":452,"height":329,"story":"A group in coordinating black and red clothing smiles for a photograph during an outing.","source":"Rectangle 50.png"},{"id":45,"file":"/media/phase01w/school-life/45-sharing-a-table.png","alt":"The joy of being together — Keystone British Schools school-life photograph","caption":"The joy of being together","category":"Community","filter":"Together","width":452,"height":329,"story":"Children smile and hold drinks around a table, a candid reminder of shared moments and friendship.","source":"Rectangle 56.png"},{"id":46,"file":"/media/phase01w/school-life/46-early-years-milestone-poster.png","alt":"A class to remember — Keystone British Schools school-life photograph","caption":"A class to remember","category":"Celebrations","filter":"Events","width":452,"height":329,"story":"A printed class photograph collage celebrates young learners and the milestones of their early school years.","source":"Rectangle 57.png"},{"id":47,"file":"/media/phase01w/school-life/47-generations-together.png","alt":"A moment to treasure — Keystone British Schools school-life photograph","caption":"A moment to treasure","category":"Community","filter":"Together","width":452,"height":329,"story":"An indoor portrait of adults with a young child captures a warm, personal moment.","source":"Rectangle 61(1).png"},{"id":48,"file":"/media/phase01w/school-life/48-students-on-an-outing.png","alt":"Together beyond the gates — Keystone British Schools school-life photograph","caption":"Together beyond the gates","category":"Community","filter":"Outside","width":452,"height":329,"story":"Students pose for a group photograph during an outing, sharing a change of scene and company.","source":"Rectangle 62.png"},{"id":49,"file":"/media/phase01w/school-life/49-community-portrait.png","alt":"A smile worth keeping — Keystone British Schools school-life photograph","caption":"A smile worth keeping","category":"Community","filter":"Together","width":452,"height":532,"story":"A portrait outdoors captures a member of the wider community, dressed for a memorable occasion.","source":"Rectangle 63.png"},{"id":50,"file":"/media/phase01w/school-life/50-early-graduation-celebration.png","alt":"A bright beginning — school-life photograph","caption":"A bright beginning","category":"Celebrations","filter":"Events","width":452,"height":329,"story":"A young graduate smiles in a red graduation gown, holding a certificate in a commemorative class photograph.","source":"Rectangle 64.png"},{"id":51,"file":"/media/phase01w/school-life/51-papilo-football-stage.png","alt":"Papilo on the world stage — editorial football reference image","caption":"Papilo on the world stage","category":"Inspiration","filter":"Inspiration","width":452,"height":329,"story":"An editorial football image supplied for a special feature on the sporting journey of Nwankwo Kanu, known as Papilo.","source":"Rectangle 65.png"},{"id":52,"file":"/media/phase01w/school-life/52-papilo-arsenal-football.png","alt":"A football story remembered — editorial football reference image","caption":"A football story remembered","category":"Inspiration","filter":"Inspiration","width":348,"height":532,"story":"An archival football photograph of a player in Arsenal colours accompanies the special Papilo editorial feature.","source":"Rectangle 66.png"},{"id":53,"file":"/media/phase01w/school-life/53-young-football-dreamer.png","alt":"The dream starts somewhere — school-life photograph","caption":"The dream starts somewhere","category":"Community","filter":"Outside","width":452,"height":329,"story":"A young person poses with a football in a yellow kit, smiling towards the camera.","source":"Rectangle 67.png"},{"id":54,"file":"/media/phase01w/school-life/54-young-player-portrait.png","alt":"Ready to play — school-life photograph","caption":"Ready to play","category":"Community","filter":"Outside","width":452,"height":329,"story":"A young student stands in a yellow football kit, ready for the next challenge.","source":"Rectangle 68.png"},{"id":55,"file":"/media/phase01w/school-life/55-shared-meal-outdoors.png","alt":"Together at the table — school-life photograph","caption":"Together at the table","category":"Community","filter":"Together","width":452,"height":329,"story":"Students hold plates and bowls outdoors, sharing a moment during mealtime.","source":"Rectangle 69(1).png"},{"id":56,"file":"/media/phase01w/school-life/56-sharing-lunch.png","alt":"A moment to share — school-life photograph","caption":"A moment to share","category":"Community","filter":"Together","width":452,"height":329,"story":"A group of classmates sit beside one another, eating and chatting during a break.","source":"Rectangle 70.png"},{"id":57,"file":"/media/phase01w/school-life/57-digital-learning-team.png","alt":"We made something — school-life photograph","caption":"We made something","category":"Learning","filter":"Learning","width":452,"height":329,"story":"Students in checked uniforms hold laptops showing digital projects they have worked on.","source":"Rectangle 71(1).png"},{"id":58,"file":"/media/phase01w/school-life/58-learners-with-laptops.png","alt":"Ideas on display — school-life photograph","caption":"Ideas on display","category":"Learning","filter":"Learning","width":452,"height":329,"story":"Three students stand together holding open laptops, proudly displaying their screens.","source":"Rectangle 72(1).png"},{"id":59,"file":"/media/phase01w/school-life/59-technology-work-on-display.png","alt":"A screen full of possibilities — school-life photograph","caption":"A screen full of possibilities","category":"Learning","filter":"Learning","width":452,"height":329,"story":"Three learners show projects on small laptops and a tablet in the school courtyard.","source":"Rectangle 73.png"},{"id":60,"file":"/media/phase01w/school-life/60-school-outing-cafe.png","alt":"Away from the classroom — school-life photograph","caption":"Away from the classroom","category":"Community","filter":"Outside","width":452,"height":329,"story":"Students sit at a food-court table, sharing a casual meal together.","source":"Rectangle 74.png"},{"id":61,"file":"/media/phase01w/school-life/61-student-leadership-portrait.png","alt":"Growing in confidence — school-life photograph","caption":"Growing in confidence","category":"Celebrations","filter":"Events","width":452,"height":329,"story":"A group of young people dressed in formal black outfits poses together for a portrait.","source":"Rectangle 75.png"},{"id":62,"file":"/media/phase01w/school-life/62-friends-around-the-table.png","alt":"Around the table — Keystone British Schools school-life photograph","caption":"Around the table","category":"Together","filter":"Together","width":452,"height":329,"story":"Students sit together at a red table with drinks and refreshments during a shared meal.","source":"Rectangle 88(2).png"},{"id":63,"file":"/media/phase01w/school-life/63-conversation-over-lunch.png","alt":"Time to catch up — Keystone British Schools school-life photograph","caption":"Time to catch up","category":"Together","filter":"Together","width":452,"height":329,"story":"Classmates gather around a red table to eat, chat and enjoy some time together.","source":"Rectangle 89(1).png"},{"id":64,"file":"/media/phase01w/school-life/64-a-table-of-friends.png","alt":"Good company — Keystone British Schools school-life photograph","caption":"Good company","category":"Together","filter":"Together","width":452,"height":329,"story":"A small group looks towards the camera while sharing refreshments around a table.","source":"Rectangle 90(2).png"},{"id":65,"file":"/media/phase01w/school-life/65-lunch-and-laughter.png","alt":"Shared moments — Keystone British Schools school-life photograph","caption":"Shared moments","category":"Together","filter":"Together","width":452,"height":329,"story":"Students sit around a table with food and drinks in an indoor dining area.","source":"Rectangle 91(1).png"},{"id":66,"file":"/media/phase01w/school-life/66-dining-out-together.png","alt":"A day out together — Keystone British Schools school-life photograph","caption":"A day out together","category":"Outings","filter":"Outside","width":452,"height":329,"story":"A wider view captures groups of students seated at several tables in a dining hall.","source":"Rectangle 92.png"},{"id":67,"file":"/media/phase01w/school-life/67-visiting-day-familiar-faces.png","alt":"Welcome to our Visiting Day — Keystone British Schools school-life photograph","caption":"Welcome to our Visiting Day","category":"Visiting Day","filter":"Events Visiting","width":452,"height":329,"story":"Visitors and members of the school community share a relaxed moment around a table in the courtyard.","source":"Rectangle 114.png"},{"id":68,"file":"/media/phase01w/school-life/68-visiting-day-courtyard.png","alt":"Our courtyard, full of life — Keystone British Schools school-life photograph","caption":"Our courtyard, full of life","category":"Visiting Day","filter":"Events Visiting","width":452,"height":329,"story":"People sit in small groups across the school courtyard, talking and spending time together.","source":"Rectangle 115.png"},{"id":69,"file":"/media/phase01w/school-life/69-visiting-day-together.png","alt":"The joy of coming together — Keystone British Schools school-life photograph","caption":"The joy of coming together","category":"Visiting Day","filter":"Events Visiting","width":452,"height":329,"story":"Children and visitors gather around tables outdoors during the school community gathering.","source":"Rectangle 116.png"},{"id":70,"file":"/media/phase01w/school-life/70-visiting-day-conversations.png","alt":"Conversations to remember — Keystone British Schools school-life photograph","caption":"Conversations to remember","category":"Visiting Day","filter":"Events Visiting","width":452,"height":329,"story":"An older visitor and a student sit beside each other while others gather nearby.","source":"Rectangle 117.png"},{"id":71,"file":"/media/phase01w/school-life/71-visiting-day-moments.png","alt":"A day of connection — Keystone British Schools school-life photograph","caption":"A day of connection","category":"Visiting Day","filter":"Events Visiting","width":452,"height":329,"story":"People of different ages share tables, conversation and refreshments outdoors.","source":"Rectangle 118.png"},{"id":72,"file":"/media/phase01w/school-life/72-student-team-lineup.png","alt":"Standing together — Keystone British Schools school-life photograph","caption":"Standing together","category":"School Community","filter":"Events","width":452,"height":329,"story":"A line of students dressed in coordinated black-and-red outfits poses outside a school building.","source":"Rectangle 119.png"},{"id":73,"file":"/media/phase01w/school-life/73-girls-in-blue.png","alt":"Friends in blue — Keystone British Schools school-life photograph","caption":"Friends in blue","category":"Friendship","filter":"Together","width":452,"height":329,"story":"A group of students in blue and white clothing poses together in the school courtyard.","source":"Rectangle 120(1).png"},{"id":74,"file":"/media/phase01w/school-life/74-outing-at-the-mall.png","alt":"Outside our usual setting — Keystone British Schools school-life photograph","caption":"Outside our usual setting","category":"Outings","filter":"Outside","width":452,"height":329,"story":"Students dressed in white gather in a seating area during an outing to a shopping centre.","source":"Rectangle 121(1).png"},{"id":75,"file":"/media/phase01w/school-life/75-school-outing-group.png","alt":"Moments beyond the classroom — Keystone British Schools school-life photograph","caption":"Moments beyond the classroom","category":"Outings","filter":"Outside","width":452,"height":329,"story":"A group of students in white clothing poses beside colourful seats inside a shopping centre.","source":"Rectangle 122(1).png"},{"id":76,"file":"/media/phase01w/school-life/76-three-friends-outing.png","alt":"A moment for three — Keystone British Schools school-life photograph","caption":"A moment for three","category":"Outings","filter":"Outside","width":452,"height":329,"story":"Three students in white dresses strike a playful pose during an outing.","source":"Rectangle 123(2).png"},{"id":77,"file":"/media/phase01w/school-life/77-friends-at-market-square.png","alt":"A smile along the way — Keystone British Schools school-life photograph","caption":"A smile along the way","category":"Outings","filter":"Outside","width":452,"height":329,"story":"Two young people pose together in a shopping-centre corridor.","source":"Rectangle 124(1).png"},{"id":78,"file":"/media/phase01w/school-life/78-market-square-visit.png","alt":"Out and about — Keystone British Schools school-life photograph","caption":"Out and about","category":"Outings","filter":"Outside","width":452,"height":329,"story":"Students gather beneath the Market Square sign for a group photograph.","source":"Rectangle 125(1).png"},{"id":79,"file":"/media/phase01w/school-life/79-market-square-memories.png","alt":"Another picture to keep — Keystone British Schools school-life photograph","caption":"Another picture to keep","category":"Outings","filter":"Outside","width":452,"height":329,"story":"A group of students takes another photo together in front of the Market Square entrance.","source":"Rectangle 126(1).png"},{"id":80,"file":"/media/phase01w/school-life/80-a-young-voice.png","alt":"A young learner speaking into a microphone with classmates gathered nearby — Keystone British Schools photograph","caption":"A young voice heard","category":"School moments","filter":"Events","width":452,"height":329,"story":"A young pupil holds a microphone while schoolmates sit nearby. A memorable moment of speaking, listening and sharing ideas together.","source":"Rectangle 128.png"},{"id":81,"file":"/media/phase01w/school-life/81-joy-in-the-courtyard.png","alt":"A cheerful group of Keystone pupils gathered together outdoors — Keystone British Schools photograph","caption":"Joy in the courtyard","category":"Friendship","filter":"Together","width":452,"height":329,"story":"Smiles and playful expressions bring this group portrait to life. It is a snapshot of the friendships and shared moments that brighten a school day.","source":"Rectangle 129.png"}]',
    };
    const document = new Proxy(realDocument, {
        get(target, key) {
            if (key === 'querySelector')
                return (selector) =>
                    selector === 'main'
                        ? rootElement
                        : rootElement.querySelector(selector);
            if (key === 'querySelectorAll')
                return (selector) => rootElement.querySelectorAll(selector);
            if (key === 'getElementById')
                return (id) =>
                    data[id]
                        ? { textContent: data[id] }
                        : rootElement.querySelector('[id="' + id + '"]');
            if (key === 'addEventListener')
                return (type, listener, options = {}) =>
                    target.addEventListener(type, listener, {
                        ...(typeof options === 'boolean'
                            ? { capture: options }
                            : options),
                        signal: controller.signal,
                    });
            const value = Reflect.get(target, key, target);
            return typeof value === 'function' ? value.bind(target) : value;
        },
    });
    const window = new Proxy(realWindow, {
        get(target, key) {
            if (key === 'addEventListener') return addEventListener;
            if (key === 'requestAnimationFrame') return requestAnimationFrame;
            const value = Reflect.get(target, key, target);
            return typeof value === 'function' ? value.bind(target) : value;
        },
    });
    const IntersectionObserver = class extends realWindow.IntersectionObserver {
        constructor(...args) {
            super(...args);
            observers.push(this);
        }
    };

    (() => {
        'use strict';
        const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!reduce && 'IntersectionObserver' in window) {
            document.documentElement.classList.add('sl-js');
            const ob = new IntersectionObserver(
                (entries) =>
                    entries.forEach((e) => {
                        if (e.isIntersecting) {
                            e.target.classList.add('is-visible');
                            ob.unobserve(e.target);
                        }
                    }),
                { threshold: 0.08, rootMargin: '0px 0px -30px 0px' },
            );
            document
                .querySelectorAll('.sl-reveal')
                .forEach((x) => ob.observe(x));
        }

        const photos = JSON.parse(
                document.getElementById('sl-gallery-data').textContent,
            ),
            buttons = [...document.querySelectorAll('[data-photo]')],
            filterButtons = [...document.querySelectorAll('[data-filter]')],
            counter = document.getElementById('gallery-counter'),
            dialog = document.getElementById('sl-lightbox'),
            photo = document.getElementById('sl-dialog-img'),
            title = document.getElementById('sl-dialog-title'),
            index = document.getElementById('sl-dialog-index');
        let selected = 0,
            displayed = photos.map((_, i) => i),
            lastTrigger = null;
        function renderDialog() {
            const item = photos[selected];
            photo.src = item.file;
            photo.alt = item.alt;
            title.textContent = item.caption;
            document.getElementById('sl-dialog-story').textContent =
                item.story || '';
            index.textContent =
                String(displayed.indexOf(selected) + 1).padStart(2, '0') +
                ' / ' +
                String(displayed.length).padStart(2, '0');
        }
        function choose(n) {
            let at = displayed.indexOf(selected);
            if (at < 0) at = 0;
            selected =
                displayed[(at + n + displayed.length) % displayed.length];
            renderDialog();
        }
        buttons.forEach((btn) =>
            btn.addEventListener('click', () => {
                lastTrigger = btn;
                selected = Number(btn.dataset.photo);
                renderDialog();
                if (dialog.showModal) dialog.showModal();
                else dialog.setAttribute('open', '');
            }),
        );
        document
            .getElementById('sl-dialog-close')
            .addEventListener('click', () => dialog.close());
        document
            .getElementById('sl-dialog-next')
            .addEventListener('click', () => choose(1));
        document
            .getElementById('sl-dialog-prev')
            .addEventListener('click', () => choose(-1));
        dialog.addEventListener('close', () => lastTrigger?.focus());
        dialog.addEventListener('click', (e) => {
            if (e.target === dialog) dialog.close();
        });
        document.addEventListener('keydown', (e) => {
            if (!dialog.open) return;
            if (e.key === 'ArrowRight') {
                e.preventDefault();
                choose(1);
            } else if (e.key === 'ArrowLeft') {
                e.preventDefault();
                choose(-1);
            }
        });
        filterButtons.forEach((btn) =>
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter;
                filterButtons.forEach((x) => {
                    const active = x === btn;
                    x.classList.toggle('is-active', active);
                    x.setAttribute('aria-pressed', String(active));
                });
                displayed = [];
                buttons.forEach((x, i) => {
                    const show =
                        filter === 'All' ||
                        x.dataset.cats.split(/\s+/).includes(filter);
                    x.classList.toggle('is-filtered-out', !show);
                    x.classList.toggle('is-filtered-in', show);
                    if (show) displayed.push(i);
                });
                counter.textContent = displayed.length;
            }),
        );
    })();

    /* Keystone Cinematic Blur Reveal — no dependencies; each page opts in automatically. */
    (() => {
        'use strict';
        const root = rootElement;
        if (!root) return;
        const motion = !window.matchMedia('(prefers-reduced-motion: reduce)')
            .matches;
        if (!motion || !('IntersectionObserver' in window)) return;
        const page = root.classList.contains('ad-page')
            ? 'admissions'
            : root.classList.contains('ka-page')
              ? 'academics'
              : root.classList.contains('sl-page')
                ? 'student-life'
                : root.querySelector('.journey, .panel')
                  ? 'discovery'
                  : 'the-school';
        const selectors = {
            discovery:
                '.panel .eyebrow, .panel h2, .panel h3, .panel .tag, .panel p, .panel a.cta',
            'the-school':
                'section h2, section h3, section .kp-eyebrow, section p[class*="eyebrow"], section p[class*="intro"], section p[class*="lead"], section .kp-news__eyebrow',
            academics:
                '.ka-page h2, .ka-page h3, .ka-page .ka-next__buttons, .ka-page .ka-pathways__description',
            'student-life':
                '.sl-page h2, .sl-page h3, .sl-page .sl-films__intro p, .sl-page .sl-visit__copy > p',
            admissions:
                '.ad-page h2, .ad-page h3, .ad-page .ad-step, .ad-page .ad-path',
        };
        const noTouch =
            '.ks-blur-reveal, .ka-reveal, .sl-reveal, .ad-reveal, .reveal, [hidden], [aria-hidden="true"], [inert], .sl-reel, .sl-motion-strip, .sl-gallery-dialog, .ad-figure, .kp-header, .kp-mobile-menu, .ka-subject, .sl-film__screen';
        const result = Array.from(root.querySelectorAll(selectors[page]))
            .filter((el) => !el.matches(noTouch) && !el.closest(noTouch))
            .filter(
                (el) => !el.closest('dialog') && !!el.getClientRects().length,
            );
        const perSection = new WeakMap();
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('ks-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { rootMargin: '0px 0px -7% 0px', threshold: 0.06 },
        );
        for (const el of result) {
            const group = el.closest('section') || root;
            const pos = perSection.get(group) || 0;
            perSection.set(group, pos + 1);
            el.style.setProperty(
                '--ks-reveal-delay',
                `${Math.min(pos % 4, 3) * 85}ms`,
            );
            el.classList.add('ks-blur-reveal');
            observer.observe(el);
        }
    })();

    return () => {
        alive = false;
        controller.abort();
        observers.forEach((o) => o.disconnect());
        frames.forEach((id) => realWindow.cancelAnimationFrame(id));
        timers.forEach((id) => realWindow.clearTimeout(id));
        rootElement.querySelectorAll('video').forEach((v) => v.pause());
        realDocument.documentElement.classList.remove(
            'sl-js',
            'ks-orbit-enabled',
        );
        realDocument.documentElement.style.overflow = '';
        realDocument.body.style.overflow = '';
    };
}
