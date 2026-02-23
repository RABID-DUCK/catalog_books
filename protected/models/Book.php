<?php

/**
 * This is the model class for table "book".
 *
 * The followings are the available columns in table 'book':
 * @property integer $id
 * @property string $title
 * @property integer $year
 * @property string $description
 * @property string $isbn
 * @property string $image
 */
class Book extends CActiveRecord
{
    public $authorIds = array();

    public static function model($className=__CLASS__) {
        return parent::model($className);
    }

    public function tableName() { return 'book'; }

    public function rules() {
        return array(
            array('title, year', 'required'),
            array('year', 'numerical', 'integerOnly'=>true),
            array('title, isbn, image', 'length', 'max'=>255),
            array('description, authorIds', 'safe'),
        );
    }

    public function relations() {
        return array(
            'authors' => array(self::MANY_MANY, 'Author', 'book_author(book_id, author_id)'),
        );
    }

    public function attributeLabels()
    {
        return array(
            'id' => 'ID',
            'title' => 'Название книги',
            'year' => 'Год издания',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'image' => 'Ссылка на обложку',
            'authorIds' => 'Авторы книги',
        );
    }

    protected function afterSave() {
        parent::afterSave();
        Yii::app()->db->createCommand()->delete('book_author', 'book_id=:id', array(':id'=>$this->id));
        if(!empty($this->authorIds)) {
            foreach($this->authorIds as $a_id) {
                Yii::app()->db->createCommand()->insert('book_author', array(
                    'book_id' => $this->id, 'author_id' => $a_id
                ));
            }
        }

        if($this->isNewRecord) { $this->sendSmsNotifications(); }
    }

    private function sendSmsNotifications() {
        if(empty($this->authorIds)) return;
        $criteria = new CDbCriteria();
        $criteria->addInCondition('author_id', $this->authorIds);
        $subs = Subscription::model()->findAll($criteria);
        foreach($subs as $sub) {
            $msg = urlencode("Новая книга: " . $this->title);
            @file_get_contents("https://smspilot.ru/api.php?send=$msg&to={$sub->phone}&apikey=informer&format=json");
        }
    }
}
