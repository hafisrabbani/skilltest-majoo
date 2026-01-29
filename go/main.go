package main

import (
	"log"
	"majoo-subscriber/mongo"
	"majoo-subscriber/redis"
)

func main() {
	mongoClient, err := mongo.Connect()
	if err != nil {
		log.Fatal(err)
	}

	log.Println("Mongo connected")

	redis.Subscribe(mongoClient)
}
