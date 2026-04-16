-- =====================================================
-- ДОБАВЛЕНИЕ АНГЛОЯЗЫЧНЫХ КОЛОНОК В ТАБЛИЦУ exhibitions
-- =====================================================

-- 1. Добавляем колонки для английских версий
ALTER TABLE `exhibitions` 
ADD COLUMN `exhib_name_en` VARCHAR(255) AFTER `exhib_name`,
ADD COLUMN `exhib_description_en` VARCHAR(255) AFTER `exhib_description`,
ADD COLUMN `exhib_description_long_en` TEXT AFTER `exhib_description_long`;

-- =====================================================
-- ЗАПОЛНЕНИЕ АНГЛОЯЗЫЧНЫХ КОЛОНОК
-- =====================================================

UPDATE `exhibitions` SET 
`exhib_name_en` = 'Rurik Dynasty',
`exhib_description_en` = 'Exhibition dedicated to the Rurik dynasty',
`exhib_description_long_en` = 'A large-scale exhibition project dedicated to the 1150th anniversary of Russian statehood. Unique exhibits include ancient manuscripts, personal belongings of rulers, household items and weapons, icons and archival documents telling the history of the dynasty that ruled for over 700 years.'
WHERE `exhib_id` = 1;

UPDATE `exhibitions` SET 
`exhib_name_en` = 'Gold of the Scythians',
`exhib_description_en` = 'Unique artifacts from burial mounds',
`exhib_description_long_en` = 'A collection of authentic Scythian gold jewelry and cult objects found during excavations of burial mounds in the Northern Black Sea region. The exhibition features famous pectorals, neck rings, earrings, plaques and weapons of Scythian kings dating back to the 7th-3rd centuries BC.'
WHERE `exhib_id` = 2;

UPDATE `exhibitions` SET 
`exhib_name_en` = 'Icons of the 17th Century',
`exhib_description_en` = 'Rare examples of icon painting',
`exhib_description_long_en` = 'An exhibition of rare 17th-century icons from the museum''s collection. Visitors will see works by masters of the Armory Chamber, Stroganov and Godunov icon painting schools, examples of Old Believer icons. A special place is occupied by icons with stamps illustrating the lives of saints.'
WHERE `exhib_id` = 3;

UPDATE `exhibitions` SET 
`exhib_name_en` = 'Peter the Great',
`exhib_description_en` = 'The era of transformation',
`exhib_description_long_en` = 'The exhibition tells about the life and work of the first Russian emperor. Personal belongings of Peter the Great, his tools, ship drawings, documents, awards, as well as items from the Petrine era: assembly dress, the first printed newspaper, instruments for scientific experiments are presented.'
WHERE `exhib_id` = 4;

UPDATE `exhibitions` SET 
`exhib_name_en` = 'The Year 1812',
`exhib_description_en` = 'Patriotic War of 1812',
`exhib_description_long_en` = 'The exhibition is dedicated to the heroic events of the Patriotic War of 1812. Genuine uniforms of the Russian and French armies, weapons, banners, awards, battle paintings, personal belongings of commanders, including M.I. Kutuzov, as well as unique documents and maps of military operations are presented.'
WHERE `exhib_id` = 5;

UPDATE `exhibitions` SET 
`exhib_name_en` = 'Art of Porcelain',
`exhib_description_en` = 'Imperial Porcelain Factory',
`exhib_description_long_en` = 'The exhibition introduces the history of Russian porcelain production from the founding of the Imperial Porcelain Factory to the present day. The exhibition features ceremonial sets, sculptures, vases, interior items created by outstanding masters and artists of different eras.'
WHERE `exhib_id` = 6;

UPDATE `exhibitions` SET 
`exhib_name_en` = 'Ancient Rus',
`exhib_description_en` = 'Birch bark manuscripts, treasures',
`exhib_description_long_en` = 'Immersion in the world of Ancient Rus through unique archaeological finds. Visitors will see genuine birch bark manuscripts telling about the daily life of Novgorodians, treasures with coins and jewelry, household items, tools, pagan cult artifacts and early Christian relics.'
WHERE `exhib_id` = 7;

UPDATE `exhibitions` SET 
`exhib_name_en` = 'Weapons of Victory',
`exhib_description_en` = '1941-1945',
`exhib_description_long_en` = 'The exhibition, timed to coincide with Victory Day, showcases military weapons from the Great Patriotic War: rifles, submachine guns, machine guns, grenades, as well as uniforms, awards, front-line letters and photographs. A special section is dedicated to the weapons of Victory - the PPSh submachine gun and the T-34 tank.'
WHERE `exhib_id` = 8;

UPDATE `exhibitions` SET 
`exhib_name_en` = 'Merchant Moscow',
`exhib_description_en` = '19th Century',
`exhib_description_long_en` = 'The exhibition recreates the atmosphere of merchant Moscow of the 19th century. Interiors of merchant mansions, merchant clothing, dishes, trade equipment, signs, advertising, banknotes are presented. A separate section tells about patronage and charity of famous merchant dynasties.'
WHERE `exhib_id` = 9;

UPDATE `exhibitions` SET 
`exhib_name_en` = 'Treasures of the Horde',
`exhib_description_en` = 'Golden collection',
`exhib_description_long_en` = 'A unique collection of Golden Horde culture items: jewelry, horse harness, weapons, ceramics, coins found during excavations of Golden Horde cities. The exhibition allows you to touch the history of one of the largest states of the Middle Ages.'
WHERE `exhib_id` = 10;

UPDATE `exhibitions` SET 
`exhib_name_en` = 'Russian Avant-garde',
`exhib_description_en` = 'Painting of the 1910s',
`exhib_description_long_en` = 'The exhibition presents works of Russian avant-garde artists of the early 20th century: K. Malevich, V. Kandinsky, M. Chagall, P. Filonov and other masters. Visitors will see paintings and graphic works demonstrating the diversity of avant-garde movements - from Rayonism to Suprematism.'
WHERE `exhib_id` = 11;

UPDATE `exhibitions` SET 
`exhib_name_en` = 'Soviet Porcelain',
`exhib_description_en` = 'Agitation porcelain',
`exhib_description_long_en` = 'A collection of agitation porcelain from the 1920s-1930s - a unique phenomenon in Soviet art. Plates, teapots, sculptures with revolutionary slogans and symbols, created by the best artists of that time. The exhibition reflects the spirit of the era of the formation of the Soviet state.'
WHERE `exhib_id` = 12;

UPDATE `exhibitions` SET 
`exhib_name_en` = 'Coins and Medals',
`exhib_description_en` = 'Numismatics',
`exhib_description_long_en` = 'The exhibition introduces the history of monetary circulation through a unique numismatic collection. Coins and medals from different eras are presented: from ancient and Old Russian to modern commemorative coins. Of particular interest are award medals of the Russian Empire and the USSR.'
WHERE `exhib_id` = 13;

UPDATE `exhibitions` SET 
`exhib_name_en` = 'Icons of Andrei Rublev',
`exhib_description_en` = 'School of the 15th Century',
`exhib_description_long_en` = 'The exhibition is dedicated to the work of the great icon painter Andrei Rublev and his school. Icons of the 15th century from the museum''s collection are presented, including works from Rublev''s circle, as well as frescoes, samples of book miniatures telling about the flowering of ancient Russian art.'
WHERE `exhib_id` = 14;

-- =====================================================
-- ПРОВЕРКА РЕЗУЛЬТАТА
-- =====================================================

-- Вывести все записи с русскими и английскими названиями
SELECT 
    exhib_id, 
    exhib_name AS 'Русское название',
    exhib_name_en AS 'English name',
    exhib_description AS 'Русское описание (краткое)',
    exhib_description_en AS 'English description (short)'
FROM `exhibitions`
ORDER BY exhib_id;

-- =====================================================
-- ПРИМЕЧАНИЕ
-- =====================================================
-- После выполнения запроса структура таблицы будет содержать следующие колонки:
-- - exhib_id (ID)
-- - exhib_name (название на русском)
-- - exhib_name_en (название на английском)
-- - exhib_description (краткое описание на русском)
-- - exhib_description_en (краткое описание на английском)
-- - exhib_description_long (полное описание на русском)
-- - exhib_description_long_en (полное описание на английском)
-- - exhib_image_path (путь к изображению)