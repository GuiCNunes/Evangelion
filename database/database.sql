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

CREATE INDEX IFK_FitnessClassTrainerId ON FitnessClass (TrainerId);
CREATE INDEX IFK_EnrollmentMemberId    ON Enrollment (MemberId);
CREATE INDEX IFK_EnrollmentClassId     ON Enrollment (ClassId);
CREATE INDEX IFK_ReviewMemberId        ON Review (MemberId);
CREATE INDEX IFK_ReviewClassId         ON Review (ClassId);

INSERT INTO User (Username, Email, Password, Name, Role)
    VALUES ('admin', 'admin@gym.com', '$2y$10$placeholder_hash_admin', 'Admin User', 'admin');

INSERT INTO User (Username, Email, Password, Name, Role, Bio, Specialization, Certifications)
    VALUES ('cristiano_ronaldo', 'cristiano@gym.com', '$2y$10$placeholder_hash_ana', 'Cristiano Ronaldo', 'trainer',
            'Certified yoga and pilates instructor with 5 years experience.', 'Yoga, Pilates', 'ACE CPT');

INSERT INTO User (Username, Email, Password, Name, Role, Bio, Specialization, Certifications)
    VALUES ('trainer_rui', 'rui@gym.com', '$2y$10$placeholder_hash_rui', 'Rui Costa', 'trainer',
            'High-intensity training specialist.', 'HIIT, Spinning', 'NASM CPT');

INSERT INTO User (Username, Email, Password, Name, Role)
    VALUES ('member_joao', 'joao@example.com', '$2y$10$placeholder_hash_joao', 'João Ferreira', 'member');

INSERT INTO FitnessClass (Name, Type, TrainerId, Capacity, DayOfWeek, StartTime, EndTime, Description)
    VALUES ('Morning Yoga', 'Yoga', 2, 15, 'Monday', '08:00', '09:00', 'Relaxing morning yoga session.');

INSERT INTO FitnessClass (Name, Type, TrainerId, Capacity, DayOfWeek, StartTime, EndTime, Description)
    VALUES ('Power HIIT', 'HIIT', 3, 20, 'Wednesday', '18:00', '19:00', 'High intensity interval training.');

INSERT INTO FitnessClass (Name, Type, TrainerId, Capacity, DayOfWeek, StartTime, EndTime, Description)
    VALUES ('Spin Class', 'Spinning', 3, 18, 'Friday', '07:00', '08:00', 'Indoor cycling at full speed.');

INSERT INTO Equipment (Name, Type, Status, Quantity)
    VALUES ('Treadmill', 'Cardio', 'available', 8);

INSERT INTO Equipment (Name, Type, Status, Quantity)
    VALUES ('Stationary Bike', 'Cardio', 'available', 6);

INSERT INTO Equipment (Name, Type, Status, Quantity)
    VALUES ('Bench Press', 'Strength', 'available', 4);

INSERT INTO Equipment (Name, Type, Status, Quantity)
    VALUES ('Rowing Machine', 'Cardio', 'maintenance', 2);

-- Sample members
INSERT INTO User (Username, Email, Password, Name, Role)
    VALUES ('member_ana2', 'ana2@example.com', '$2y$10$placeholder', 'Ana Martins', 'member');
INSERT INTO User (Username, Email, Password, Name, Role)
    VALUES ('member_carlos', 'carlos@example.com', '$2y$10$placeholder', 'Carlos Costa', 'member');
INSERT INTO User (Username, Email, Password, Name, Role)
    VALUES ('member_andre', 'andre@example.com', '$2y$10$placeholder', 'André Restivo', 'member');

-- Sample enrollments (MemberId → ClassId)
INSERT INTO Enrollment (MemberId, ClassId) VALUES (4, 1);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (4, 2);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (5, 1);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (6, 2);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (6, 3);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (7, 1);
INSERT INTO Enrollment (MemberId, ClassId) VALUES (7, 3);

-- Sample reviews
INSERT INTO Review (MemberId, ClassId, Rating, Comment)
    VALUES (4, 1, 5, 'Best yoga class I have attended. Very relaxing and well taught.');
INSERT INTO Review (MemberId, ClassId, Rating, Comment)
    VALUES (4, 2, 4, 'Brutal but worth it. Left completely destroyed in the best way.');
INSERT INTO Review (MemberId, ClassId, Rating, Comment)
    VALUES (5, 1, 4, 'Great atmosphere. The trainer really knows how to keep everyone motivated.');
INSERT INTO Review (MemberId, ClassId, Rating, Comment)
    VALUES (6, 2, 5, 'Power HIIT is no joke. Lost 3kg in the first month just from this class.');
INSERT INTO Review (MemberId, ClassId, Rating, Comment)
    VALUES (6, 3, 3, 'Spin class is good but the room gets very hot. Bring a towel.');
INSERT INTO Review (MemberId, ClassId, Rating, Comment)
    VALUES (7, 1, 5, 'Excellent for relieving stress after a long day. Highly recommend.');
INSERT INTO Review (MemberId, ClassId, Rating, Comment)
    VALUES (7, 3, 4, 'Indoor cycling at its finest. Fast-paced and the music is great.');
