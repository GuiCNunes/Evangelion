DROP TABLE IF EXISTS ContactMessage;
DROP TABLE IF EXISTS Review;
DROP TABLE IF EXISTS Enrollment;
DROP TABLE IF EXISTS FitnessClass;
DROP TABLE IF EXISTS Equipment;
DROP TABLE IF EXISTS User;

CREATE TABLE User (
    UserId    INTEGER PRIMARY KEY AUTOINCREMENT,
    Username  TEXT NOT NULL UNIQUE,
    Email     TEXT NOT NULL UNIQUE,
    Password  TEXT NOT NULL,
    Name      TEXT NOT NULL,
    Role      TEXT NOT NULL DEFAULT 'member',
    Photo     TEXT,
    Bio       TEXT,
    Specialization TEXT,
    Certifications TEXT,
    Plan      TEXT DEFAULT NULL
);

CREATE TABLE FitnessClass (
    ClassId     INTEGER PRIMARY KEY AUTOINCREMENT,
    Name        TEXT NOT NULL,
    Type        TEXT NOT NULL,
    TrainerId   INTEGER,
    Capacity    INTEGER NOT NULL DEFAULT 20,
    DayOfWeek   TEXT NOT NULL,
    StartTime   TEXT NOT NULL,
    EndTime     TEXT NOT NULL,
    Description TEXT,
    FOREIGN KEY (TrainerId) REFERENCES User(UserId)
        ON DELETE SET NULL ON UPDATE NO ACTION
);

CREATE TABLE Enrollment (
    EnrollmentId INTEGER PRIMARY KEY AUTOINCREMENT,
    MemberId     INTEGER NOT NULL,
    ClassId      INTEGER NOT NULL,
    EnrolledAt   DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(MemberId, ClassId),
    FOREIGN KEY (MemberId) REFERENCES User(UserId)
        ON DELETE CASCADE ON UPDATE NO ACTION,
    FOREIGN KEY (ClassId) REFERENCES FitnessClass(ClassId)
        ON DELETE CASCADE ON UPDATE NO ACTION
);

CREATE TABLE Review (
    ReviewId  INTEGER PRIMARY KEY AUTOINCREMENT,
    MemberId  INTEGER NOT NULL,
    ClassId   INTEGER NOT NULL,
    Rating    INTEGER NOT NULL CHECK(Rating >= 1 AND Rating <= 5),
    Comment   TEXT,
    CreatedAt DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(MemberId, ClassId),
    FOREIGN KEY (MemberId) REFERENCES User(UserId)
        ON DELETE CASCADE ON UPDATE NO ACTION,
    FOREIGN KEY (ClassId) REFERENCES FitnessClass(ClassId)
        ON DELETE CASCADE ON UPDATE NO ACTION
);

CREATE TABLE Equipment (
    EquipmentId INTEGER PRIMARY KEY AUTOINCREMENT,
    Name        TEXT NOT NULL,
    Type        TEXT NOT NULL,
    Status      TEXT NOT NULL DEFAULT 'available',
    Quantity    INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE ContactMessage (
    MessageId   INTEGER PRIMARY KEY AUTOINCREMENT,
    Name        TEXT NOT NULL,
    Email       TEXT NOT NULL,
    Subject     TEXT NOT NULL,
    Message     TEXT NOT NULL,
    Status      TEXT NOT NULL DEFAULT 'unread',
    AdminNote   TEXT,
    CreatedAt   DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IFK_FitnessClassTrainerId ON FitnessClass (TrainerId);
CREATE INDEX IFK_EnrollmentMemberId    ON Enrollment (MemberId);
CREATE INDEX IFK_EnrollmentClassId     ON Enrollment (ClassId);
CREATE INDEX IFK_ReviewMemberId        ON Review (MemberId);
CREATE INDEX IFK_ReviewClassId         ON Review (ClassId);

-- Admin
INSERT INTO User (Username, Email, Password, Name, Role)
    VALUES ('admin', 'admin@evangelion.pt', '$2y$10$B2uQhIFPOVGpiZsqfWFP9.Dpiw5UTSAbl2flLfp3qRR6vZ1URoU5m', 'Admin', 'admin');

-- Trainers (UserId 2-5)
INSERT INTO User (Username, Email, Password, Name, Role, Bio, Specialization, Certifications)
    VALUES ('guilherme.nunes', 'guilherme.nunes@evangelion.pt', '$2y$10$B2uQhIFPOVGpiZsqfWFP9.Dpiw5UTSAbl2flLfp3qRR6vZ1URoU5m', 'Guilherme Nunes', 'trainer',
            'Black belt in Brazilian Jiu-Jitsu with over 10 years of competition experience. Passionate about teaching ground control and submission technique to all levels.', 'BJJ, Grappling', 'IBJJF Certified');

INSERT INTO User (Username, Email, Password, Name, Role, Bio, Specialization, Certifications)
    VALUES ('carlos.costa', 'carlos.costa@evangelion.pt', '$2y$10$B2uQhIFPOVGpiZsqfWFP9.Dpiw5UTSAbl2flLfp3qRR6vZ1URoU5m', 'Carlos Costa', 'trainer',
            'Certified yoga instructor specializing in Hatha and Vinyasa flow. Believes movement and breath are the foundation of everything.', 'Yoga, Meditation', 'RYT-200, Yoga Alliance');

INSERT INTO User (Username, Email, Password, Name, Role, Bio, Specialization, Certifications)
    VALUES ('andre.restivo', 'andre.restivo@evangelion.pt', '$2y$10$B2uQhIFPOVGpiZsqfWFP9.Dpiw5UTSAbl2flLfp3qRR6vZ1URoU5m', 'André Restivo', 'trainer',
            'Strength and conditioning coach with a background in powerlifting. Helped dozens of athletes break personal records and build real functional strength.', 'Strength, Powerlifting', 'NSCA-CSCS');

INSERT INTO User (Username, Email, Password, Name, Role, Bio, Specialization, Certifications)
    VALUES ('henrique.oliveira', 'henrique.oliveira@evangelion.pt', '$2y$10$B2uQhIFPOVGpiZsqfWFP9.Dpiw5UTSAbl2flLfp3qRR6vZ1URoU5m', 'Henrique Oliveira', 'trainer',
            'Former amateur boxer with 8 years of coaching experience. Focuses on technique, footwork, and building the kind of conditioning that actually holds up in a fight.', 'Boxing, Conditioning', 'AIBA Certified Coach');

-- Members — famous players (UserId 6-12)
INSERT INTO User (Username, Email, Password, Name, Role)
    VALUES ('cr7', 'cristiano.ronaldo@evangelion.pt', '$2y$10$B2uQhIFPOVGpiZsqfWFP9.Dpiw5UTSAbl2flLfp3qRR6vZ1URoU5m', 'Cristiano Ronaldo', 'member');

INSERT INTO User (Username, Email, Password, Name, Role)
    VALUES ('messi10', 'lionel.messi@evangelion.pt', '$2y$10$B2uQhIFPOVGpiZsqfWFP9.Dpiw5UTSAbl2flLfp3qRR6vZ1URoU5m', 'Lionel Messi', 'member');

INSERT INTO User (Username, Email, Password, Name, Role)
    VALUES ('neymarjr', 'neymar.jr@evangelion.pt', '$2y$10$B2uQhIFPOVGpiZsqfWFP9.Dpiw5UTSAbl2flLfp3qRR6vZ1URoU5m', 'Neymar Jr', 'member');

INSERT INTO User (Username, Email, Password, Name, Role)
    VALUES ('mbappe7', 'kylian.mbappe@evangelion.pt', '$2y$10$B2uQhIFPOVGpiZsqfWFP9.Dpiw5UTSAbl2flLfp3qRR6vZ1URoU5m', 'Kylian Mbappé', 'member');

INSERT INTO User (Username, Email, Password, Name, Role)
    VALUES ('haaland9', 'erling.haaland@evangelion.pt', '$2y$10$B2uQhIFPOVGpiZsqfWFP9.Dpiw5UTSAbl2flLfp3qRR6vZ1URoU5m', 'Erling Haaland', 'member');

INSERT INTO User (Username, Email, Password, Name, Role)
    VALUES ('zlatan', 'zlatan.ibrahimovic@evangelion.pt', '$2y$10$B2uQhIFPOVGpiZsqfWFP9.Dpiw5UTSAbl2flLfp3qRR6vZ1URoU5m', 'Zlatan Ibrahimović', 'member');

INSERT INTO User (Username, Email, Password, Name, Role)
    VALUES ('salah11', 'mohamed.salah@evangelion.pt', '$2y$10$B2uQhIFPOVGpiZsqfWFP9.Dpiw5UTSAbl2flLfp3qRR6vZ1URoU5m', 'Mohamed Salah', 'member');

-- Classes
-- BJJ (Guilherme Nunes = UserId 2)
INSERT INTO FitnessClass (Name, Type, TrainerId, Capacity, DayOfWeek, StartTime, EndTime, Description)
    VALUES ('BJJ Fundamentals', 'BJJ', 2, 16, 'Monday', '19:00', '20:30', 'Takedowns, guard passing, and basic submissions. All levels welcome.');
INSERT INTO FitnessClass (Name, Type, TrainerId, Capacity, DayOfWeek, StartTime, EndTime, Description)
    VALUES ('BJJ Open Mat', 'BJJ', 2, 20, 'Wednesday', '20:00', '21:30', 'Free rolling session with coaching available. Intermediate and above.');
INSERT INTO FitnessClass (Name, Type, TrainerId, Capacity, DayOfWeek, StartTime, EndTime, Description)
    VALUES ('BJJ Competition Prep', 'BJJ', 2, 12, 'Friday', '19:00', '20:30', 'Focused drilling and live rounds for competitors.');

-- Yoga (Carlos Costa = UserId 3)
INSERT INTO FitnessClass (Name, Type, TrainerId, Capacity, DayOfWeek, StartTime, EndTime, Description)
    VALUES ('Morning Flow', 'Yoga', 3, 18, 'Tuesday', '08:00', '09:00', 'Start your day with a full-body Vinyasa flow. All levels.');
INSERT INTO FitnessClass (Name, Type, TrainerId, Capacity, DayOfWeek, StartTime, EndTime, Description)
    VALUES ('Evening Restore', 'Yoga', 3, 18, 'Thursday', '20:00', '21:00', 'Restorative yoga and breathwork to wind down. Perfect for beginners.');
INSERT INTO FitnessClass (Name, Type, TrainerId, Capacity, DayOfWeek, StartTime, EndTime, Description)
    VALUES ('Weekend Yoga', 'Yoga', 3, 20, 'Saturday', '10:00', '11:15', 'Longer session mixing Hatha and Yin styles. Bring a mat.');

-- Strength (André Restivo = UserId 4)
INSERT INTO FitnessClass (Name, Type, TrainerId, Capacity, DayOfWeek, StartTime, EndTime, Description)
    VALUES ('Strength Basics', 'Strength', 4, 14, 'Monday', '07:00', '08:00', 'Squat, bench, deadlift — the three lifts that matter. Form first.');
INSERT INTO FitnessClass (Name, Type, TrainerId, Capacity, DayOfWeek, StartTime, EndTime, Description)
    VALUES ('Power Hour', 'Strength', 4, 14, 'Wednesday', '07:00', '08:00', 'Olympic lifting and compound movements. Intermediate level.');
INSERT INTO FitnessClass (Name, Type, TrainerId, Capacity, DayOfWeek, StartTime, EndTime, Description)
    VALUES ('Friday Heavy', 'Strength', 4, 14, 'Friday', '07:00', '08:00', 'Max effort day. Come ready to lift something heavy.');

-- Boxing (Henrique Oliveira = UserId 5)
INSERT INTO FitnessClass (Name, Type, TrainerId, Capacity, DayOfWeek, StartTime, EndTime, Description)
    VALUES ('Boxing Intro', 'Boxing', 5, 16, 'Tuesday', '18:00', '19:00', 'Stance, footwork, jab-cross. Never put on gloves before? This is for you.');
INSERT INTO FitnessClass (Name, Type, TrainerId, Capacity, DayOfWeek, StartTime, EndTime, Description)
    VALUES ('Bag Work & Combinations', 'Boxing', 5, 16, 'Thursday', '18:00', '19:00', 'Heavy bag work with combination drills. Good cardio, real technique.');
INSERT INTO FitnessClass (Name, Type, TrainerId, Capacity, DayOfWeek, StartTime, EndTime, Description)
    VALUES ('Sparring Session', 'Boxing', 5, 10, 'Saturday', '11:00', '12:30', 'Controlled sparring with coaching. Intermediate and above only.');

-- Equipment
INSERT INTO Equipment (Name, Type, Status, Quantity) VALUES ('Barbell', 'Strength', 'available', 8);
INSERT INTO Equipment (Name, Type, Status, Quantity) VALUES ('Power Rack', 'Strength', 'available', 4);
INSERT INTO Equipment (Name, Type, Status, Quantity) VALUES ('Heavy Bag', 'Boxing', 'available', 6);
INSERT INTO Equipment (Name, Type, Status, Quantity) VALUES ('Speed Bag', 'Boxing', 'available', 3);
INSERT INTO Equipment (Name, Type, Status, Quantity) VALUES ('Yoga Mat', 'Yoga', 'available', 20);
INSERT INTO Equipment (Name, Type, Status, Quantity) VALUES ('BJJ Mat', 'BJJ', 'available', 1);
INSERT INTO Equipment (Name, Type, Status, Quantity) VALUES ('Grappling Dummy', 'BJJ', 'maintenance', 2);
INSERT INTO Equipment (Name, Type, Status, Quantity) VALUES ('Foam Roller', 'Recovery', 'available', 10);

-- Enrollments
-- Cristiano Ronaldo (6): BJJ Fundamentals(1), Boxing Intro(10), Strength Basics(7)
INSERT INTO Enrollment (MemberId, ClassId) VALUES (6, 1);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (6, 10);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (6, 7);

-- Messi (7): Yoga Morning Flow(4), BJJ Fundamentals(1), Evening Restore(5)
INSERT INTO Enrollment (MemberId, ClassId) VALUES (7, 4);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (7, 1);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (7, 5);

-- Neymar (8): Boxing Intro(10), Bag Work(11), BJJ Open Mat(2)
INSERT INTO Enrollment (MemberId, ClassId) VALUES (8, 10);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (8, 11);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (8, 2);

-- Mbappé (9): Strength Basics(7), Power Hour(8), Boxing Intro(10)
INSERT INTO Enrollment (MemberId, ClassId) VALUES (9, 7);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (9, 8);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (9, 10);

-- Haaland (10): Strength Basics(7), Friday Heavy(9), Power Hour(8)
INSERT INTO Enrollment (MemberId, ClassId) VALUES (10, 7);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (10, 9);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (10, 8);

-- Zlatan (11): Boxing Intro(10), Sparring(12), Bag Work(11)
INSERT INTO Enrollment (MemberId, ClassId) VALUES (11, 10);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (11, 12);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (11, 11);

-- Salah (12): Morning Flow(4), Weekend Yoga(6), Evening Restore(5)
INSERT INTO Enrollment (MemberId, ClassId) VALUES (12, 4);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (12, 6);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (12, 5);

INSERT INTO User (Username, Email, Password, Name, Role)
    VALUES ('feupinho', 'feupinho@evangelion.pt', '$2y$10$B2uQhIFPOVGpiZsqfWFP9.Dpiw5UTSAbl2flLfp3qRR6vZ1URoU5m', 'Feupinho', 'member');

INSERT INTO Enrollment (MemberId, ClassId) VALUES (13, 1);

-- Reviews
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (13, 1, 1, 'estou cansado');
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (6, 1, 5, 'melhor aula de bjj que ja tive. o guilherme sabe mesmo o que faz, aprendi mais nesta hora e meia do que em meses noutros sitios. o frango la em baixo depois da aula e literalmente perfeito');
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (6, 10, 3, 'a aula e boa mas vim aqui a pensar que havia um campo de futebol em algum lado. nao ha. 3 estrelas');
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (6, 7, 5, 'o andre nao deixa passar nada. tres sessoes ate parar de curvar as costas no deadlift mas agora sinto completamente diferente. recomendo a toda a gente');
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (7, 4, 5, 'el carlos es muy buen profesor. llego medio dormido y salgo sintiendome otra persona. y el pollo del cafe tambem ajuda mucho, 10/10');
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (7, 1, 4, 'clase muy tecnica y el guilherme tiene mucha paciencia. perdi contra un tipo de 60kg. experiencia humillante. vuelvo la semana que viene');
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (8, 10, 5, 'cara o henrique e incrivel mesmo. meu jab melhorou mais em 3 sessoes aqui do que em anos treinando em outro lugar. recomendo demais');
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (8, 11, 4, 'aula de saco muito intensa mano. boas combinacoes, musica boa, energia boa. as maos ficaram doendo dois dias mas valeu muito');
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (8, 2, 2, 'fui no open mat achando que ia me dar bem. fui submetido 11 vezes em 90 minutos. ONZE. tambem nao tem futebol aqui o que e uma vergonha absurda');
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (9, 7, 4, 'le cours est bien expliqué, andre est très sérieux. bonne ambiance. je voulais un cours de foot mais apparemment ca nexiste pas ici. 4 etoiles quand meme');
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (9, 10, 5, 'meilleur cours de boxe que jai eu. les exercices de footwork etaient durs mais henrique explique toujours pourquoi. le lendemain jai eu les mollets en feu');
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (10, 7, 5, 'o andre e um monstro e faz-te sentir um monstro tambem. fiz 160kg no deadlift pela primeira vez. o sanduiche de frango do cafe e elite mesmo');
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (10, 9, 5, 'Friday Heavy não é para fracos. Adoro. Toda a gente focada, o André puxa por ti sem ser chato. 5 estrelas sem hesitar.');
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (11, 10, 5, 'Eu sou o Zlatan. Já pratiquei muitos desportos. Esta aula de boxe é uma das melhores coisas que já experimentei. O Henrique não perde tempo.');
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (11, 12, 4, 'sparring controlado e tecnico. bom coaching durante os rounds. so reclamação e mesmo a falta de campo de futebol, e um problema serio');
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (11, 11, 3, 'o saco e um saco. ja bati em sacos melhores. mas o frango do cafe depois quase compensou');
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (12, 4, 5, 'O Carlos é um professor excelente. A aula da manhã muda mesmo o tom do dia todo. Muito calmo, muito focado. Recomendo a toda a gente.');
INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (12, 6, 4, 'O yoga ao fim de semana foi mais difícil do que esperava. Boa mistura de estilos. Fiquei para o frango depois e não me arrependo nada.');
