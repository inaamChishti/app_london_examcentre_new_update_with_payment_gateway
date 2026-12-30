<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Map of entry_code => full paper combination name (Excel column E).
     * Both paper_component and component_name are set to this value.
     */
    private array $updates = [
        // Paper 2 A
        '7042AA' => 'Paper 1 A: The Age of the Crusades, c1071–1204 | Paper 2 A: Royal Authority and the Angevin Kings, 1154–1216',
        '7042BA' => 'Paper 1 B: Spain in the Age of Discovery, 1469–1598 | Paper 2 A: Royal Authority and the Angevin Kings, 1154–1216',
        '7042EA' => 'Paper 1 E: Russia in the Age of Absolutism and Enlightenment, 1682–1796 | Paper 2 A: Royal Authority and the Angevin Kings, 1154–1216',
        '7042HA' => 'Paper 1 H: Tsarist and Communist Russia, 1855–1964 | Paper 2 A: Royal Authority and the Angevin Kings, 1154–1216',
        '7042KA' => 'Paper 1 K: The Making of a Superpower: USA, 1865–1975 | Paper 2 A: Royal Authority and the Angevin Kings, 1154–1216',
        '7042LA' => 'Paper 1 L: The Quest for Political Stability: Germany, 1871–1991 | Paper 2 A: Royal Authority and the Angevin Kings, 1154–1216',
        // Paper 2 B
        '7042AB' => 'Paper 1 A: The Age of the Crusades, c1071–1204 | Paper 2 B: The Wars of the Roses, 1450–1499',
        '7042BB' => 'Paper 1 B: Spain in the Age of Discovery, 1469–1598 | Paper 2 B: The Wars of the Roses, 1450–1499',
        '7042EB' => 'Paper 1 E: Russia in the Age of Absolutism and Enlightenment, 1682–1796 | Paper 2 B: The Wars of the Roses, 1450–1499',
        '7042HB' => 'Paper 1 H: Tsarist and Communist Russia, 1855–1964 | Paper 2 B: The Wars of the Roses, 1450–1499',
        '7042KB' => 'Paper 1 K: The Making of a Superpower: USA, 1865–1975 | Paper 2 B: The Wars of the Roses, 1450–1499',
        '7042LB' => 'Paper 1 L: The Quest for Political Stability: Germany, 1871–1991 | Paper 2 B: The Wars of the Roses, 1450–1499',
        // Paper 2 C
        '7042DC' => 'Paper 1 D: Stuart Britain and the Crisis of Monarchy, 1603–1702 | Paper 2 C: The Reformation in Europe, c1500–1564',
        '7042FC' => 'Paper 1 F: Industrialisation and the People: Britain, c1783–1885 | Paper 2 C: The Reformation in Europe, c1500–1564',
        '7042GC' => 'Paper 1 G: Challenge and Transformation: Britain, c1851–1964 | Paper 2 C: The Reformation in Europe, c1500–1564',
        '7042JC' => 'Paper 1 J: The British Empire, c1857–1967 | Paper 2 C: The Reformation in Europe, c1500–1564',
        // Paper 2 D
        '7042AD' => 'Paper 1 A: The Age of the Crusades, c1071–1204 | Paper 2 D: Religious Conflict and the Church in England, c1529–c1570',
        '7042BD' => 'Paper 1 B: Spain in the Age of Discovery, 1469–1598 | Paper 2 D: Religious Conflict and the Church in England, c1529–c1570',
        '7042ED' => 'Paper 1 E: Russia in the Age of Absolutism and Enlightenment, 1682–1796 | Paper 2 D: Religious Conflict and the Church in England, c1529–c1570',
        '7042HD' => 'Paper 1 H: Tsarist and Communist Russia, 1855–1964 | Paper 2 D: Religious Conflict and the Church in England, c1529–c1570',
        '7042KD' => 'Paper 1 K: The Making of a Superpower: USA, 1865–1975 | Paper 2 D: Religious Conflict and the Church in England, c1529–c1570',
        '7042LD' => 'Paper 1 L: The Quest for Political Stability: Germany, 1871–1991 | Paper 2 D: Religious Conflict and the Church in England, c1529–c1570',
        // Paper 2 E
        '7042AE' => 'Paper 1 A: The Age of the Crusades, c1071–1204 | Paper 2 E: The English Revolution, 1625–1660',
        '7042BE' => 'Paper 1 B: Spain in the Age of Discovery, 1469–1598 | Paper 2 E: The English Revolution, 1625–1660',
        '7042EE' => 'Paper 1 E: Russia in the Age of Absolutism and Enlightenment, 1682–1796 | Paper 2 E: The English Revolution, 1625–1660',
        '7042HE' => 'Paper 1 H: Tsarist and Communist Russia, 1855–1964 | Paper 2 E: The English Revolution, 1625–1660',
        '7042KE' => 'Paper 1 K: The Making of a Superpower: USA, 1865–1975 | Paper 2 E: The English Revolution, 1625–1660',
        '7042LE' => 'Paper 1 L: The Quest for Political Stability: Germany, 1871–1991 | Paper 2 E: The English Revolution, 1625–1660',
        // Paper 2 F
        '7042CF' => 'Paper 1 C: The Tudors: England, 1485–1603 | Paper 2 F: The Sun King: Louis XIV, France and Europe, 1643–1715',
        '7042FF' => 'Paper 1 F: Industrialisation and the People: Britain, c1783–1885 | Paper 2 F: The Sun King: Louis XIV, France and Europe, 1643–1715',
        '7042GF' => 'Paper 1 G: Challenge and Transformation: Britain, c1851–1964 | Paper 2 F: The Sun King: Louis XIV, France and Europe, 1643–1715',
        '7042JF' => 'Paper 1 J: The British Empire, c1857–1967 | Paper 2 F: The Sun King: Louis XIV, France and Europe, 1643–1715',
        // Paper 2 G
        '7042CG' => 'Paper 1 C: The Tudors: England, 1485–1603 | Paper 2 G: The Birth of the USA, 1760–1801',
        '7042DG' => 'Paper 1 D: Stuart Britain and the Crisis of Monarchy, 1603–1702 | Paper 2 G: The Birth of the USA, 1760–1801',
        '7042FG' => 'Paper 1 F: Industrialisation and the People: Britain, c1783–1885 | Paper 2 G: The Birth of the USA, 1760–1801',
        '7042GG' => 'Paper 1 G: Challenge and Transformation: Britain, c1851–1964 | Paper 2 G: The Birth of the USA, 1760–1801',
        '7042JG' => 'Paper 1 J: The British Empire, c1857–1967 | Paper 2 G: The Birth of the USA, 1760–1801',
        // Paper 2 H
        '7042CH' => 'Paper 1 C: The Tudors: England, 1485–1603 | Paper 2 H: France in Revolution, 1774–1815',
        '7042DH' => 'Paper 1 D: Stuart Britain and the Crisis of Monarchy, 1603–1702 | Paper 2 H: France in Revolution, 1774–1815',
        '7042FH' => 'Paper 1 F: Industrialisation and the People: Britain, c1783–1885 | Paper 2 H: France in Revolution, 1774–1815',
        '7042GH' => 'Paper 1 G: Challenge and Transformation: Britain, c1851–1964 | Paper 2 H: France in Revolution, 1774–1815',
        '7042JH' => 'Paper 1 J: The British Empire, c1857–1967 | Paper 2 H: France in Revolution, 1774–1815',
        // Paper 2 J
        '7042CJ' => 'Paper 1 C: The Tudors: England, 1485–1603 | Paper 2 J: America: A Nation Divided, c1845–1877',
        '7042DJ' => 'Paper 1 D: Stuart Britain and the Crisis of Monarchy, 1603–1702 | Paper 2 J: America: A Nation Divided, c1845–1877',
        '7042FJ' => 'Paper 1 F: Industrialisation and the People: Britain, c1783–1885 | Paper 2 J: America: A Nation Divided, c1845–1877',
        '7042GJ' => 'Paper 1 G: Challenge and Transformation: Britain, c1851–1964 | Paper 2 J: America: A Nation Divided, c1845–1877',
        '7042JJ' => 'Paper 1 J: The British Empire, c1857–1967 | Paper 2 J: America: A Nation Divided, c1845–1877',
        // Paper 2 K
        '7042CK' => 'Paper 1 C: The Tudors: England, 1485–1603 | Paper 2 K: International Relations and Global Conflict, c1890–1941',
        '7042DK' => 'Paper 1 D: Stuart Britain and the Crisis of Monarchy, 1603–1702 | Paper 2 K: International Relations and Global Conflict, c1890–1941',
        '7042FK' => 'Paper 1 F: Industrialisation and the People: Britain, c1783–1885 | Paper 2 K: International Relations and Global Conflict, c1890–1941',
        '7042GK' => 'Paper 1 G: Challenge and Transformation: Britain, c1851–1964 | Paper 2 K: International Relations and Global Conflict, c1890–1941',
        '7042JK' => 'Paper 1 J: The British Empire, c1857–1967 | Paper 2 K: International Relations and Global Conflict, c1890–1941',
        // Paper 2 L
        '7042CL' => 'Paper 1 C: The Tudors: England, 1485–1603 | Paper 2 L: Italy and Fascism, c1900–1945',
        '7042DL' => 'Paper 1 D: Stuart Britain and the Crisis of Monarchy, 1603–1702 | Paper 2 L: Italy and Fascism, c1900–1945',
        '7042FL' => 'Paper 1 F: Industrialisation and the People: Britain, c1783–1885 | Paper 2 L: Italy and Fascism, c1900–1945',
        '7042GL' => 'Paper 1 G: Challenge and Transformation: Britain, c1851–1964 | Paper 2 L: Italy and Fascism, c1900–1945',
        '7042JL' => 'Paper 1 J: The British Empire, c1857–1967 | Paper 2 L: Italy and Fascism, c1900–1945',
        // Paper 2 M
        '7042AM' => 'Paper 1 A: The Age of the Crusades, c1071–1204 | Paper 2 M: Wars and Welfare: Britain in Transition, 1906–1957',
        '7042BM' => 'Paper 1 B: Spain in the Age of Discovery, 1469–1598 | Paper 2 M: Wars and Welfare: Britain in Transition, 1906–1957',
        '7042EM' => 'Paper 1 E: Russia in the Age of Absolutism and Enlightenment, 1682–1796 | Paper 2 M: Wars and Welfare: Britain in Transition, 1906–1957',
        '7042HM' => 'Paper 1 H: Tsarist and Communist Russia, 1855–1964 | Paper 2 M: Wars and Welfare: Britain in Transition, 1906–1957',
        '7042KM' => 'Paper 1 K: The Making of a Superpower: USA, 1865–1975 | Paper 2 M: Wars and Welfare: Britain in Transition, 1906–1957',
        '7042LM' => 'Paper 1 L: The Quest for Political Stability: Germany, 1871–1991 | Paper 2 M: Wars and Welfare: Britain in Transition, 1906–1957',
        // Paper 2 N
        '7042CN' => 'Paper 1 C: The Tudors: England, 1485–1603 | Paper 2 N: Revolution and Dictatorship: Russia, 1917–1953',
        '7042DN' => 'Paper 1 D: Stuart Britain and the Crisis of Monarchy, 1603–1702 | Paper 2 N: Revolution and Dictatorship: Russia, 1917–1953',
        '7042FN' => 'Paper 1 F: Industrialisation and the People: Britain, c1783–1885 | Paper 2 N: Revolution and Dictatorship: Russia, 1917–1953',
        '7042GN' => 'Paper 1 G: Challenge and Transformation: Britain, c1851–1964 | Paper 2 N: Revolution and Dictatorship: Russia, 1917–1953',
        '7042JN' => 'Paper 1 J: The British Empire, c1857–1967 | Paper 2 N: Revolution and Dictatorship: Russia, 1917–1953',
        // Paper 2 O
        '7042CO' => 'Paper 1 C: The Tudors: England, 1485–1603 | Paper 2 O: Democracy and Nazism: Germany, 1918–1945',
        '7042DO' => 'Paper 1 D: Stuart Britain and the Crisis of Monarchy, 1603–1702 | Paper 2 O: Democracy and Nazism: Germany, 1918–1945',
        '7042FO' => 'Paper 1 F: Industrialisation and the People: Britain, c1783–1885 | Paper 2 O: Democracy and Nazism: Germany, 1918–1945',
        '7042GO' => 'Paper 1 G: Challenge and Transformation: Britain, c1851–1964 | Paper 2 O: Democracy and Nazism: Germany, 1918–1945',
        '7042JO' => 'Paper 1 J: The British Empire, c1857–1967 | Paper 2 O: Democracy and Nazism: Germany, 1918–1945',
        // Paper 2 P
        '7042CP' => 'Paper 1 C: The Tudors: England, 1485–1603 | Paper 2 P: The Transformation of China, 1936–1997',
        '7042DP' => 'Paper 1 D: Stuart Britain and the Crisis of Monarchy, 1603–1702 | Paper 2 P: The Transformation of China, 1936–1997',
        '7042FP' => 'Paper 1 F: Industrialisation and the People: Britain, c1783–1885 | Paper 2 P: The Transformation of China, 1936–1997',
        '7042GP' => 'Paper 1 G: Challenge and Transformation: Britain, c1851–1964 | Paper 2 P: The Transformation of China, 1936–1997',
        '7042JP' => 'Paper 1 J: The British Empire, c1857–1967 | Paper 2 P: The Transformation of China, 1936–1997',
        // Paper 2 Q
        '7042CQ' => 'Paper 1 C: The Tudors: England, 1485–1603 | Paper 2 Q: The American Dream: Reality and Illusion, 1945–1980',
        '7042DQ' => 'Paper 1 D: Stuart Britain and the Crisis of Monarchy, 1603–1702 | Paper 2 Q: The American Dream: Reality and Illusion, 1945–1980',
        '7042FQ' => 'Paper 1 F: Industrialisation and the People: Britain, c1783–1885 | Paper 2 Q: The American Dream: Reality and Illusion, 1945–1980',
        '7042GQ' => 'Paper 1 G: Challenge and Transformation: Britain, c1851–1964 | Paper 2 Q: The American Dream: Reality and Illusion, 1945–1980',
        '7042JQ' => 'Paper 1 J: The British Empire, c1857–1967 | Paper 2 Q: The American Dream: Reality and Illusion, 1945–1980',
        // Paper 2 R
        '7042CR' => 'Paper 1 C: The Tudors: England, 1485–1603 | Paper 2 R: The Cold War, c1945–1991',
        '7042DR' => 'Paper 1 D: Stuart Britain and the Crisis of Monarchy, 1603–1702 | Paper 2 R: The Cold War, c1945–1991',
        '7042FR' => 'Paper 1 F: Industrialisation and the People: Britain, c1783–1885 | Paper 2 R: The Cold War, c1945–1991',
        '7042GR' => 'Paper 1 G: Challenge and Transformation: Britain, c1851–1964 | Paper 2 R: The Cold War, c1945–1991',
        '7042JR' => 'Paper 1 J: The British Empire, c1857–1967 | Paper 2 R: The Cold War, c1945–1991',
        // Paper 2 S
        '7042AS' => 'Paper 1 A: The Age of the Crusades, c1071–1204 | Paper 2 S: The Making of Modern Britain, 1951–2007',
        '7042BS' => 'Paper 1 B: Spain in the Age of Discovery, 1469–1598 | Paper 2 S: The Making of Modern Britain, 1951–2007',
        '7042ES' => 'Paper 1 E: Russia in the Age of Absolutism and Enlightenment, 1682–1796 | Paper 2 S: The Making of Modern Britain, 1951–2007',
        '7042HS' => 'Paper 1 H: Tsarist and Communist Russia, 1855–1964 | Paper 2 S: The Making of Modern Britain, 1951–2007',
        '7042KS' => 'Paper 1 K: The Making of a Superpower: USA, 1865–1975 | Paper 2 S: The Making of Modern Britain, 1951–2007',
        '7042LS' => 'Paper 1 L: The Quest for Political Stability: Germany, 1871–1991 | Paper 2 S: The Making of Modern Britain, 1951–2007',
        // Paper 2 T
        '7042CT' => 'Paper 1 C: The Tudors: England, 1485–1603 | Paper 2 T: The Crisis of Communism: The USSR and the Soviet Empire, 1953–2000',
        '7042DT' => 'Paper 1 D: Stuart Britain and the Crisis of Monarchy, 1603–1702 | Paper 2 T: The Crisis of Communism: The USSR and the Soviet Empire, 1953–2000',
        '7042FT' => 'Paper 1 F: Industrialisation and the People: Britain, c1783–1885 | Paper 2 T: The Crisis of Communism: The USSR and the Soviet Empire, 1953–2000',
        '7042GT' => 'Paper 1 G: Challenge and Transformation: Britain, c1851–1964 | Paper 2 T: The Crisis of Communism: The USSR and the Soviet Empire, 1953–2000',
        '7042JT' => 'Paper 1 J: The British Empire, c1857–1967 | Paper 2 T: The Crisis of Communism: The USSR and the Soviet Empire, 1953–2000',
    ];

    public function up(): void
    {
        foreach ($this->updates as $entryCode => $name) {
            DB::table('option_codes')
                ->where('entry_code', $entryCode)
                ->where('specification_code', '7042')
                ->update([
                    'paper_component' => $name,
                    'component_name'  => $name,
                ]);
        }
    }

    public function down(): void
    {
        DB::table('option_codes')
            ->where('specification_code', '7042')
            ->whereIn('entry_code', array_keys($this->updates))
            ->update([
                'paper_component' => 'History',
                'component_name'  => 'History',
            ]);
    }
};
