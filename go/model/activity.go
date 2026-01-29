package model

import "time"

type ActivityLog struct {
	UserID    int       `bson:"user_id"`
	Action    string    `bson:"action"`
	Payload   any       `bson:"payload"`
	CreatedAt time.Time `bson:"created_at"`
}
